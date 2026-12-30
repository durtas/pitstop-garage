package pt.ipleiria.pitstopgarage.modelo;

public class LinhaEncomenda {
    private String nome;
    private int quantidade;
    private double precoUnitario;

    public LinhaEncomenda(String nome, int quantidade, double precoUnitario) {
        this.nome = nome;
        this.quantidade = quantidade;
        this.precoUnitario = precoUnitario;
    }

    public String getNome() {
        return nome;
    }

    public int getQuantidade() {
        return quantidade;
    }

    public double getPrecoUnitario() {
        return precoUnitario;
    }

    public double getSubtotal() {
        return precoUnitario * quantidade;
    }
}