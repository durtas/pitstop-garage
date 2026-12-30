package pt.ipleiria.pitstopgarage.modelo;

public class LinhaCarrinho {
    private int id;
    private Peca peca;
    private int quantidade;

    public LinhaCarrinho(int id, Peca peca, int quantidade) {
        this.id = id;
        this.peca = peca;
        this.quantidade = quantidade;
    }

    public int getId() {
        return id;
    }

    public Peca getPeca() {
        return peca;
    }

    public int getQuantidade() {
        return quantidade;
    }

    public void setQuantidade(int quantidade) {
        this.quantidade = quantidade;
    }

    public double getSubtotal() {
        return peca.getPreco() * quantidade;
    }
}