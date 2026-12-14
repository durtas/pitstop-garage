<?php

use yii\db\Migration;

class m261125_100200_dados_de_teste extends Migration
{
    public function safeUp()
    {
        $agora = time();
        $seguranca = Yii::$app->security;

        // admin entra no backoffice; os clientes entram na app (username = email)
        $this->batchInsert('{{%user}}',
            ['id', 'username', 'email', 'nome', 'telefone', 'nif', 'admin', 'auth_key', 'password_hash', 'status', 'created_at', 'updated_at'],
            [
                [1, 'admin', 'admin@pitstop.pt', 'Administrador', null, null, 1, $seguranca->generateRandomString(), $seguranca->generatePasswordHash('admin12345'), 10, $agora, $agora],
                [2, 'joao.silva@exemplo.pt', 'joao.silva@exemplo.pt', 'João Silva', '912345678', '123456789', 0, $seguranca->generateRandomString(), $seguranca->generatePasswordHash('12345678'), 10, $agora, $agora],
                [3, 'ana.costa@exemplo.pt', 'ana.costa@exemplo.pt', 'Ana Costa', '934567890', '234567891', 0, $seguranca->generateRandomString(), $seguranca->generatePasswordHash('12345678'), 10, $agora, $agora],
            ]
        );

        $this->batchInsert('{{%categoria}}', ['id', 'nome'], [
            [1, 'Travões'], [2, 'Filtros'], [3, 'Óleos'], [4, 'Baterias'],
            [5, 'Iluminação'], [6, 'Escovas'], [7, 'Suspensão'],
        ]);

        $this->batchInsert('{{%carro}}', ['id', 'marca', 'modelo', 'ano_inicio', 'ano_fim', 'foto'], [
            [1, 'Renault', 'Clio IV', 2012, 2019, 'renault-clio-iv.jpg'],
            [2, 'Renault', 'Captur', 2013, 2019, 'renault-captur.jpg'],
            [3, 'Dacia', 'Sandero II', 2012, 2020, 'dacia-sandero-ii.jpg'],
            [4, 'Volkswagen', 'Golf VII', 2012, 2020, 'volkswagen-golf-vii.jpg'],
            [5, 'Peugeot', '208', 2012, 2019, 'peugeot-208.jpg'],
            [6, 'Seat', 'Ibiza V', 2017, 2024, 'seat-ibiza-v.jpg'],
            [7, 'Opel', 'Corsa E', 2014, 2019, 'opel-corsa-e.jpg'],
            [8, 'Fiat', 'Punto', 2012, 2018, 'fiat-punto.jpg'],
            [9, 'BMW', 'Série 1 (F20)', 2011, 2019, 'bmw-serie-1-f20.jpg'],
            [10, 'Toyota', 'Yaris III', 2011, 2020, 'toyota-yaris-iii.jpg'],
        ]);

        foreach ((new \yii\db\Query())->select('foto')->from('{{%carro}}')->column() as $foto) {
            $this->copiarImagem('carros/' . $foto, 'carros/' . $foto);
        }

        $todos = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
        // [id, categoria, nome, marca, referência, preço, stock, descrição, carros compatíveis, imagem]
        $pecas = [
            [1, 1, 'Pastilhas de travão dianteiras', 'Bosch', 'PG-10482', 38.90, 14, 'Jogo de 4 pastilhas para o eixo dianteiro, com indicador de desgaste.', [1, 2, 3], 'pastilhas'],
            [2, 1, 'Pastilhas de travão traseiras', 'Brembo', 'PG-10497', 34.50, 9, 'Jogo de 4 pastilhas para o eixo traseiro.', [1, 2, 3], 'pastilhas'],
            [3, 1, 'Discos de travão dianteiros (par)', 'Brembo', 'PG-10533', 72.00, 6, 'Par de discos ventilados para o eixo dianteiro.', [1, 3, 5], 'discos'],
            [4, 1, 'Líquido de travões DOT 4 (1 L)', 'Castrol', 'PG-10610', 14.90, 30, 'Líquido de travões sintético. Trocar de 2 em 2 anos.', $todos, 'liquido'],
            [5, 1, 'Sensor de desgaste das pastilhas', 'Valeo', 'PG-10622', 12.40, 18, 'Acende o aviso no painel quando as pastilhas estão gastas.', [4, 9], 'sensor'],
            [6, 1, 'Pastilhas de travão dianteiras', 'ATE', 'PG-10701', 41.50, 11, 'Jogo de 4 pastilhas cerâmicas para o eixo dianteiro.', [4, 6], 'pastilhas'],
            [7, 2, 'Filtro de óleo', 'Mann-Filter', 'PG-20317', 9.50, 40, 'Filtro de óleo de rosca, com válvula anti-retorno.', [1, 2, 3, 7], 'filtro_oleo'],
            [8, 2, 'Filtro de ar', 'Mann-Filter', 'PG-20344', 16.90, 22, 'Filtro de ar do motor.', [4, 6], 'filtro_ar'],
            [9, 2, 'Filtro de habitáculo (pólen)', 'Bosch', 'PG-20388', 13.20, 25, 'Filtro do ar que entra no habitáculo, retém pólen e poeiras.', [5, 7, 10], 'habitaculo'],
            [10, 2, 'Filtro de combustível', 'Purflux', 'PG-20412', 24.80, 8, 'Filtro de gasóleo com separador de água.', [1, 3, 5], 'combustivel'],
            [11, 3, 'Óleo de motor 5W-30 (5 L)', 'Castrol', 'PG-30155', 42.90, 20, 'Óleo sintético 5W-30, embalagem de 5 litros.', $todos, 'oleo'],
            [12, 3, 'Óleo de motor 5W-40 (5 L)', 'Total', 'PG-30170', 38.50, 15, 'Óleo sintético 5W-40, embalagem de 5 litros.', $todos, 'oleo'],
            [13, 3, 'Líquido de refrigeração (5 L)', 'Repsol', 'PG-30210', 17.90, 12, 'Anticongelante pronto a usar, até -35 °C.', $todos, 'refrigeracao'],
            [14, 4, 'Bateria 60 Ah', 'Varta', 'PG-40102', 89.90, 7, 'Bateria de 12 V e 60 Ah, 540 A de arranque.', [1, 2, 3, 5, 7, 8], 'bateria'],
            [15, 4, 'Bateria 70 Ah', 'Bosch', 'PG-40118', 109.00, 5, 'Bateria de 12 V e 70 Ah, 640 A de arranque.', [4, 6, 9], 'bateria'],
            [16, 5, 'Lâmpada H7 (par)', 'Philips', 'PG-50021', 19.90, 35, 'Par de lâmpadas H7 de 55 W para os faróis.', [1, 4, 5, 6, 7], 'lampada'],
            [17, 5, 'Lâmpada H4', 'Osram', 'PG-50034', 8.90, 28, 'Lâmpada H4 de 60/55 W (médios e máximos).', [3, 8, 10], 'lampada'],
            [18, 6, 'Escovas limpa-vidros (par)', 'Bosch', 'PG-60011', 24.90, 16, 'Par de escovas planas para o para-brisas.', [1, 2, 5, 7], 'escovas'],
            [19, 6, 'Escova limpa-vidros traseira', 'Valeo', 'PG-60025', 11.50, 10, 'Escova para o vidro traseiro.', [1, 3, 4], 'escovas'],
            [20, 7, 'Amortecedor dianteiro', 'Monroe', 'PG-70044', 64.00, 4, 'Amortecedor a gás, vende-se à unidade.', [1, 2], 'amortecedor'],
            [21, 7, 'Kit de batentes e foles', 'Sachs', 'PG-70061', 29.90, 6, 'Protege a haste do amortecedor do pó e da sujidade.', [4, 6], 'kit'],
        ];

        $linhasPeca = [];
        $linhasCompatibilidade = [];
        foreach ($pecas as $p) {
            $foto = $p[4] . '.jpg';
            $this->copiarImagem('pecas/' . $p[9] . '.jpg', 'pecas/' . $foto);
            $linhasPeca[] = [$p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $p[6], $p[7], $foto];
            foreach ($p[8] as $carroId) {
                $linhasCompatibilidade[] = [$p[0], $carroId];
            }
        }
        $this->batchInsert('{{%peca}}', ['id', 'categoria_id', 'nome', 'marca', 'referencia', 'preco', 'stock', 'descricao', 'foto'], $linhasPeca);
        $this->batchInsert('{{%peca_carro}}', ['peca_id', 'carro_id'], $linhasCompatibilidade);

        $this->batchInsert('{{%avaliacao}}', ['peca_id', 'user_id', 'estrelas', 'comentario', 'data'], [
            [1, 2, 5, 'Montei no meu Clio e travam muito melhor. Chegaram em dois dias.', '2026-10-25 18:30:00'],
            [1, 3, 4, 'Boas pastilhas, mas chiaram um pouco nos primeiros dias.', '2026-10-28 10:12:00'],
            [11, 3, 5, 'Bom preço para 5 litros.', '2026-11-02 21:05:00'],
        ]);

        // encomenda antiga do João, já entregue (a próxima fica com o n.º 1042)
        $this->insert('{{%encomenda}}', [
            'id' => 1041,
            'user_id' => 2,
            'data' => '2026-10-20 15:40:00',
            'morada' => 'Rua das Oficinas, 12',
            'codigo_postal' => '2400-000',
            'localidade' => 'Leiria',
            'pagamento' => 'mbway',
            'estado' => 'entregue',
            'portes' => 4.90,
            'total' => 66.80,
        ]);
        $this->batchInsert('{{%encomenda_linha}}', ['encomenda_id', 'peca_id', 'quantidade', 'preco_unitario'], [
            [1041, 7, 2, 9.50],
            [1041, 11, 1, 42.90],
        ]);
    }

    // as imagens de teste estão em console/migrations/imagens e vão para backend/web/uploads
    private function copiarImagem($origem, $destino)
    {
        $destino = Yii::getAlias('@backend/web/uploads/' . $destino);
        if (!is_dir(dirname($destino))) {
            mkdir(dirname($destino), 0775, true);
        }
        copy(__DIR__ . '/imagens/' . $origem, $destino);
    }

    public function safeDown()
    {
        $this->delete('{{%encomenda_linha}}');
        $this->delete('{{%encomenda}}');
        $this->delete('{{%carrinho_linha}}');
        $this->delete('{{%avaliacao}}');
        $this->delete('{{%peca_carro}}');
        $this->delete('{{%peca}}');
        $this->delete('{{%carro}}');
        $this->delete('{{%categoria}}');
        $this->delete('{{%user}}', ['id' => [1, 2, 3]]);
    }
}
