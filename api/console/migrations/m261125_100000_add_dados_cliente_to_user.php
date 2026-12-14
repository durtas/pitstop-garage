<?php

use yii\db\Migration;

class m261125_100000_add_dados_cliente_to_user extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%user}}', 'nome', $this->string(100));
        $this->addColumn('{{%user}}', 'telefone', $this->string(20));
        $this->addColumn('{{%user}}', 'nif', $this->string(9));
        $this->addColumn('{{%user}}', 'admin', $this->smallInteger()->notNull()->defaultValue(0));
        $this->addColumn('{{%user}}', 'access_token', $this->string(64)->unique());
    }

    public function safeDown()
    {
        $this->dropColumn('{{%user}}', 'access_token');
        $this->dropColumn('{{%user}}', 'admin');
        $this->dropColumn('{{%user}}', 'nif');
        $this->dropColumn('{{%user}}', 'telefone');
        $this->dropColumn('{{%user}}', 'nome');
    }
}
