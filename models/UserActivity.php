<?php

namespace app\models;

use yii\db\ActiveRecord;

class UserActivity extends ActiveRecord
{
    /**
     * @return string
     */
    public static function tableName(): string
    {
        return 'user_activities';
    }
}
