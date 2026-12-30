package pt.ipleiria.pitstopgarage.modelo;

import java.util.ArrayList;

public class SingletonGestorLoja {
    private static SingletonGestorLoja instance = null;
    private ArrayList<Peca> pecas;
    private ArrayList<LinhaCarrinho> carrinho;

    public static synchronized SingletonGestorLoja getInstance() {
        if (instance == null) {
            instance = new SingletonGestorLoja();
        }
        return instance;
    }

    private SingletonGestorLoja() {
        pecas = new ArrayList<>();
        carrinho = new ArrayList<>();
        gerarPecas();
    }

    private void gerarPecas() {
        pecas.add(new Peca(1, 1, "Pastilhas de travão dianteiras", "Bosch", "PG-10482",
                "Jogo de 4 pastilhas para o eixo dianteiro, com indicador de desgaste.", 38.90, 14, null));
        pecas.add(new Peca(2, 1, "Pastilhas de travão traseiras", "Brembo", "PG-10497",
                "Jogo de 4 pastilhas para o eixo traseiro.", 34.50, 9, null));
        pecas.add(new Peca(3, 1, "Discos de travão dianteiros (par)", "Brembo", "PG-10533",
                "Par de discos ventilados para o eixo dianteiro.", 72.00, 6, null));
        pecas.add(new Peca(4, 1, "Líquido de travões DOT 4 (1 L)", "Castrol", "PG-10610",
                "Líquido de travões sintético. Trocar de 2 em 2 anos.", 14.90, 30, null));
        pecas.add(new Peca(7, 2, "Filtro de óleo", "Mann-Filter", "PG-20317",
                "Filtro de óleo de rosca, com válvula anti-retorno.", 9.50, 40, null));
        pecas.add(new Peca(8, 2, "Filtro de ar", "Mann-Filter", "PG-20344",
                "Filtro de ar do motor.", 16.90, 22, null));
        pecas.add(new Peca(9, 2, "Filtro de habitáculo (pólen)", "Bosch", "PG-20388",
                "Filtro do ar que entra no habitáculo, retém pólen e poeiras.", 13.20, 25, null));
        pecas.add(new Peca(10, 2, "Filtro de combustível", "Purflux", "PG-20412",
                "Filtro de gasóleo com separador de água.", 24.80, 8, null));
    }

    public ArrayList<Peca> getPecas() {
        return new ArrayList<>(pecas);
    }

    public Peca getPeca(int id) {
        for (Peca peca : pecas) {
            if (peca.getId() == id) {
                return peca;
            }
        }
        return null;
    }

    public ArrayList<LinhaCarrinho> getCarrinho() {
        return new ArrayList<>(carrinho);
    }

    public void adicionarAoCarrinho(Peca peca, int quantidade) {
        for (LinhaCarrinho linha : carrinho) {
            if (linha.getPeca().getId() == peca.getId()) {
                linha.setQuantidade(Math.min(linha.getQuantidade() + quantidade, peca.getStock()));
                return;
            }
        }
        carrinho.add(new LinhaCarrinho(peca.getId(), peca, quantidade));
    }

    public void removerDoCarrinho(int idLinha) {
        for (int i = 0; i < carrinho.size(); i++) {
            if (carrinho.get(i).getId() == idLinha) {
                carrinho.remove(i);
                return;
            }
        }
    }

    public double getTotalCarrinho() {
        double total = 0;
        for (LinhaCarrinho linha : carrinho) {
            total += linha.getSubtotal();
        }
        return total;
    }
}