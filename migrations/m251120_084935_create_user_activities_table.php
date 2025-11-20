<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user_activities}}`.
 */
class m251120_084935_create_user_activities_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user_activities}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'activity_type' => "ENUM('banner_click','promo_view','message_read') NOT NULL",
            'activity_data' => $this->text(),
            'created_at' => $this->dateTime()->notNull(),
        ]);
        
        $this->createIndex(
            'idx_user_activities_user_id',
            '{{%user_activities}}',
            'user_id'
        );
        
        $this->addForeignKey(
            'fk_user_activities_user',
            '{{%user_activities}}',
            'user_id',
            '{{%users}}',
            'id',
            'CASCADE',
            'RESTRICT'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'fk_user_activities_user',
            '{{%user_activities}}'
        );
        
        $this->dropIndex(
            'idx_user_activities_user_id',
            '{{%user_activities}}'
        );
        
        $this->dropTable('{{%user_activities}}');
    }
}
