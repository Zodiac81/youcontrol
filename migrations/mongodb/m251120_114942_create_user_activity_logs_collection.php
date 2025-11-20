<?php

use yii\mongodb\Migration;

class m251120_114942_create_user_activity_logs_collection extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        
        $this->createCollection('user_activity_logs');
        
        $this->createIndex('user_activity_logs', ['user_id' => 1, 'action' => 1, 'created_at' => -1,]);
    }
    
    /**
     * {@inheritdoc}
     */
    public function down()
    {
        $this->dropCollection('user_activity_logs');
    }
}
