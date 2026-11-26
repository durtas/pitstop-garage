<?php

use yii\db\Migration;

class m261125_100100_create_tabelas_loja extends Migration
{
    public function safeUp()
    {
        $opcoes = null;
        if ($this->db->driverName === 'mysql') {
            $opcoes = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%categoria}}', [
            'id' => $this->primaryKey(),
            'nome' => $this->string(60)->notNull()->unique(),
        ], $opcoes);

        // um carro é uma geração de um modelo, por exemplo Renault Clio IV de 2012 a 2019
        $this->createTable('{{%carro}}', [
            'id' => $this->primaryKey(),
            'marca' => $this->string(40)->notNull(),
            'modelo' => $this->string(60)->notNull(),
            'ano_inicio' => $this->smallInteger()->notNull(),
            'ano_fim' => $this->smallInteger()->notNull(),
            'foto' => $this->string(255),
        ], $opcoes);

        $this->createTable('{{%peca}}', [
            'id' => $this->primaryKey(),
            'categoria_id' => $this->integer()->notNull(),
            'nome' => $this->string(120)->notNull(),
            'marca' => $this->string(60)->notNull(),
            'referencia' => $this->string(30)->notNull()->unique(),
            'descricao' => $this->text(),
            'preco' => $this->decimal(10, 2)->notNull(),
            'stock' => $this->integer()->notNull()->defaultValue(0),
            'foto' => $this->string(255),
        ], $opcoes);
        $this->addForeignKey('fk_peca_categoria', '{{%peca}}', 'categoria_id', '{{%categoria}}', 'id', 'RESTRICT', 'CASCADE');

        // compatibilidade entre peças e carros (muitos para muitos)
        $this->createTable('{{%peca_carro}}', [
            'peca_id' => $this->integer()->notNull(),
            'carro_id' => $this->integer()->notNull(),
        ], $opcoes);
        $this->addPrimaryKey('pk_peca_carro', '{{%peca_carro}}', ['peca_id', 'carro_id']);
        $this->addForeignKey('fk_peca_carro_peca', '{{%peca_carro}}', 'peca_id', '{{%peca}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_peca_carro_carro', '{{%peca_carro}}', 'carro_id', '{{%carro}}', 'id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%avaliacao}}', [
            'id' => $this->primaryKey(),
            'peca_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'estrelas' => $this->smallInteger()->notNull(),
            'comentario' => $this->text(),
            'data' => $this->dateTime()->notNull(),
        ], $opcoes);
        $this->createIndex('idx_avaliacao_peca_user', '{{%avaliacao}}', ['peca_id', 'user_id'], true);
        $this->addForeignKey('fk_avaliacao_peca', '{{%avaliacao}}', 'peca_id', '{{%peca}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_avaliacao_user', '{{%avaliacao}}', 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%carrinho_linha}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'peca_id' => $this->integer()->notNull(),
            'quantidade' => $this->integer()->notNull()->defaultValue(1),
        ], $opcoes);
        $this->createIndex('idx_carrinho_user_peca', '{{%carrinho_linha}}', ['user_id', 'peca_id'], true);
        $this->addForeignKey('fk_carrinho_user', '{{%carrinho_linha}}', 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_carrinho_peca', '{{%carrinho_linha}}', 'peca_id', '{{%peca}}', 'id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%encomenda}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'data' => $this->dateTime()->notNull(),
            'morada' => $this->string(150)->notNull(),
            'codigo_postal' => $this->string(8)->notNull(),
            'localidade' => $this->string(60)->notNull(),
            'pagamento' => $this->string(20)->notNull(),
            'estado' => $this->string(20)->notNull()->defaultValue('pendente'),
            'portes' => $this->decimal(10, 2)->notNull()->defaultValue(0),
            'total' => $this->decimal(10, 2)->notNull()->defaultValue(0),
        ], $opcoes);
        $this->addForeignKey('fk_encomenda_user', '{{%encomenda}}', 'user_id', '{{%user}}', 'id', 'RESTRICT', 'CASCADE');

        $this->createTable('{{%encomenda_linha}}', [
            'id' => $this->primaryKey(),
            'encomenda_id' => $this->integer()->notNull(),
            'peca_id' => $this->integer()->notNull(),
            'quantidade' => $this->integer()->notNull(),
            'preco_unitario' => $this->decimal(10, 2)->notNull(),
        ], $opcoes);
        $this->addForeignKey('fk_linha_encomenda', '{{%encomenda_linha}}', 'encomenda_id', '{{%encomenda}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_linha_peca', '{{%encomenda_linha}}', 'peca_id', '{{%peca}}', 'id', 'RESTRICT', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropTable('{{%encomenda_linha}}');
        $this->dropTable('{{%encomenda}}');
        $this->dropTable('{{%carrinho_linha}}');
        $this->dropTable('{{%avaliacao}}');
        $this->dropTable('{{%peca_carro}}');
        $this->dropTable('{{%peca}}');
        $this->dropTable('{{%carro}}');
        $this->dropTable('{{%categoria}}');
    }
}
