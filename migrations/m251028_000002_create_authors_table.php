<?php

use yii\db\Migration;

class m251028_000002_create_authors_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%authors}}', [
            'id' => $this->primaryKey(),
            'full_name' => $this->string(255)->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-authors-full_name', '{{%authors}}', 'full_name');
    }

    public function safeDown()
    {
        $this->dropTable('{{%authors}}');
    }
}
