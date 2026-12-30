package pt.ipleiria.pitstopgarage.modelo;

import java.text.SimpleDateFormat;
import java.util.ArrayList;
import java.util.Collections;
import java.util.Date;
import java.util.Locale;

public class SingletonGestorLoja {
    private static SingletonGestorLoja instance = null;
    private ArrayList<Peca> pecas;
    private ArrayList<LinhaCarrinho> carrinho;
    private ArrayList<Encomenda> encomendas;

    public static final double PORTES = 4.90;

    public static synchronized SingletonGestorLoja getInstance() {
        if (instance == null) {
            instance = new SingletonGestorLoja();
        }
        return instance;
    }

    private SingletonGestorLoja() {
        pecas = new ArrayList<>();
        carrinho = new ArrayList<>();
        encomendas = new ArrayList<>();
        gerarPecas();
        gerarEncomendas();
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

    private void gerarEncomendas() {
        ArrayList<LinhaEncomenda> linhas = new ArrayList<>();
        linhas.add(new LinhaEncomenda("Filtro de óleo", 2, 9.50));
        linhas.add(new LinhaEncomenda("Óleo de motor 5W-30 (5 L)", 1, 42.90));
        encomendas.add(new Encomenda(1041, "2026-10-20 15:40:00", "entregue", "Rua das Oficinas, 12",
                "2400-000", "Leiria", "mbway", PORTES, 66.80, linhas));
    }

    public ArrayList<Encomenda> getEncomendas() {
        ArrayList<Encomenda> lista = new ArrayList<>(encomendas);
        Collections.reverse(lista);
        return lista;
    }

    public Encomenda getEncomenda(int id) {
        for (Encomenda encomenda : encomendas) {
            if (encomenda.getId() == id) {
                return encomenda;
            }
        }
        return null;
    }

    public void cancelarEncomenda(int id) {
        Encomenda encomenda = getEncomenda(id);
        if (encomenda != null && encomenda.getEstado().equals("pendente")) {
            encomenda.setEstado("cancelada");
        }
    }

    public Encomenda getUltimaEncomenda() {
        if (encomendas.isEmpty()) {
            return null;
        }
        return encomendas.get(encomendas.size() - 1);
    }

    public Encomenda criarEncomenda(String morada, String codigoPostal, String localidade, String pagamento) {
        ArrayList<LinhaEncomenda> linhas = new ArrayList<>();
        for (LinhaCarrinho linha : carrinho) {
            linhas.add(new LinhaEncomenda(linha.getPeca().getNome(), linha.getQuantidade(), linha.getPeca().getPreco()));
        }

        Encomenda ultima = getUltimaEncomenda();
        int id = (ultima == null) ? 1 : ultima.getId() + 1;
        String data = new SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault()).format(new Date());

        Encomenda encomenda = new Encomenda(id, data, "pendente", morada, codigoPostal, localidade,
                pagamento, PORTES, getTotalCarrinho() + PORTES, linhas);
        encomendas.add(encomenda);
        carrinho.clear();
        return encomenda;
    }
}