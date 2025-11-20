<?php

namespace app\commands;

use Carbon\Carbon;
use MongoDB\Client;
use Yii;
use yii\console\Controller;
use yii\db\Exception;

class SeederController extends Controller
{
    /**
     * @param int $count
     * @return void
     * @throws Exception
     */
    public function actionUsers(int $count = 1000000): void
    {
        $batchSize = 10000;
        $records = [];
        
        for ($i = 1; $i <= $count; $i++) {
            $records[] = [
                'email' => "user$i@test.com",
                'is_active' => rand(0,1),
            ];
            
            if (count($records) === $batchSize) {
                Yii::$app->db->createCommand()
                    ->batchInsert('users', ['email', 'is_active'], $records)
                    ->execute();
                $records = [];
            }
        }
        
        if (!empty($records)) {
            Yii::$app->db->createCommand()
                ->batchInsert('users', ['email', 'is_active'], $records)
                ->execute();
        }
        
        echo "Done";
    }
    
    
    /**
     * @param int $count
     * @return void
     * @throws Exception
     */
    public function actionUserActivities(int $count = 100000): void
    {
        $batchSize = 5000;
        $records = [];
        $activityTypes = ['banner_click', 'promo_view', 'message_read'];
        
        for ($i = 1; $i <= $count; $i++) {
            $records[] = [
                'user_id' => rand(1, 1000000),
                'activity_type' => $activityTypes[array_rand($activityTypes)],
                'activity_data' => 'some activity data',
                'created_at' => Carbon::now()->subDays(rand(0, 1))->toDateTimeString(),
            ];
            
            if (count($records) === $batchSize) {
                Yii::$app->db->createCommand()
                    ->batchInsert('user_activities', ['user_id', 'activity_type', 'activity_data', 'created_at'], $records)
                    ->execute();
                $records = [];
            }
        }
        
        if (!empty($records)) {
            Yii::$app->db->createCommand()
                ->batchInsert('user_activities', ['user_id', 'activity_type', 'activity_data', 'created_at'], $records)
                ->execute();
        }
        
        echo "Done";
    }
    
    /**
     * @param int $count
     * @return void
     */
    public function actionUserActivityLogs(int $count = 10000): void
    {
        $client = new Client("mongodb://mongo:27017");
        
        $collection = $client
            ->selectDatabase('youcontrol_test_db')
            ->selectCollection('user_activity_logs');
        
        $actions = [
            'view_product',
            'search',
            'add_to_cart',
            'purchase',
        ];
        
        $batch = [];
        
        for ($i = 0; $i < $count; $i++) {
            
            $batch[] = [
                'user_id' => rand(1, 1000000),
                'action'  => $actions[array_rand($actions)],
                'created_at' => Carbon::now()->subDays(rand(0, 1))->toDateTimeString()
            ];
            
            if (count($batch) === 1000) {
                $collection->insertMany($batch);
                $batch = [];
            }
        }
        
        if (!empty($batch)) {
            $collection->insertMany($batch);
        }
        
        echo "Done";
    }
}