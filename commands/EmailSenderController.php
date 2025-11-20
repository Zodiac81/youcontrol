<?php

namespace app\commands;

use app\models\User;
use app\models\UserActivity;
use Carbon\Carbon;
use app\jobs\SendEmailJob;
use MongoDB\Client;
use Yii;
use yii\console\Controller;

class EmailSenderController extends Controller
{
    /**
     * @param int $batchSize
     * @return void
     */
    public function actionSend(int $batchSize = 500): void
    {
        $since = Carbon::now()->subDay()->toDateTimeString();
        
        $client = new Client("mongodb://mongo:27017");
        
        $collection = $client
            ->selectDatabase('youcontrol_test_db')
            ->selectCollection('user_activity_logs');
        
        $pipeline = [
            ['$match' => ['action' => 'view_product', 'created_at' => ['$gte' => $since]]],
            ['$group' => ['_id' => '$user_id', 'views' => ['$sum' => 1]]],
            ['$match' => ['views' => ['$gte' => 3]]],
        ];
        
        $mongoUsers = [];
        foreach ($collection->aggregate($pipeline) as $item) {
            $mongoUsers[] = $item['_id'];
        }
        
        $mysqlUsers = UserActivity::find()
            ->select(['user_id'])
            ->distinct()
            ->where(['>=', 'created_at', $since])
            ->column();
        
        $userIds = array_unique(array_merge($mongoUsers, $mysqlUsers));
        
        if (empty($userIds)) {
            echo "No users to send email.\n";
        }
        
        $emails = User::find()
            ->select(['email'])
            ->where(['id' => $userIds, 'is_active' => 1])
            ->column();
       
        echo "Active emails to send: " . count($emails) . "\n";
        
        foreach (array_chunk($emails, $batchSize) as $batch) {
            foreach ($batch as $email) {
                try {
                    Yii::$app->queue->push(new SendEmailJob([
                        'to' => $email,
                        'subject' => 'Take a look at the new proposition',
                        'body' => 'Hi there! We have noted your activity. Take a look at the new propositions!',
                    ]));
                } catch (\Throwable $e) {
                    echo "Failed to push email for {$email}: " . $e->getMessage() . PHP_EOL;
                }
            }
        }
        
        echo "The mailing was successful\n";
    }
}