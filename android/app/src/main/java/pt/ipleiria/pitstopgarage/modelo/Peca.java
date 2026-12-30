package pt.ipleiria.pitstopgarage.modelo;

public class Peca {
    private int id;
    private int categoriaId;
    private String nome;
    private String marca;
    private String referencia;
    private String descricao;
    private double preco;
    private int stock;
    private String foto;

    public Peca(int id, int categoriaId, String nome, String marca, String referencia,
                String descricao, double preco, int stock, String foto) {
        this.id = id;
        this.categoriaId = categoriaId;
        this.nome = nome;
        this.marca = marca;
        this.referencia = referencia;
        this.descricao = descricao;
        this.preco = preco;
        this.stock = stock;
        this.foto = foto;
    }

    public int getId() {
        return id;
    }

    public int getCategoriaId() {
        return categoriaId;
    }

    public String getNome() {
        return nome;
    }

    public String getMarca() {
        return marca;
    }

    public String getReferencia() {
        return referencia;
    }

    public String getDescricao() {
        return descricao;
    }

    public double getPreco() {
        return preco;
    }

    public int getStock() {
        return stock;
    }

    public String getFoto() {
        return foto;
    }
}