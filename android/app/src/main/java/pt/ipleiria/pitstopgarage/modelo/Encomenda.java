package pt.ipleiria.pitstopgarage.modelo;

import java.util.ArrayList;

public class Encomenda {
    private int id;
    private String data;
    private String estado;
    private String morada;
    private String codigoPostal;
    private String localidade;
    private String pagamento;
    private double portes;
    private double total;
    private ArrayList<LinhaEncomenda> linhas;

    public Encomenda(int id, String data, String estado, String morada, String codigoPostal,
                     String localidade, String pagamento, double portes, double total,
                     ArrayList<LinhaEncomenda> linhas) {
        this.id = id;
        this.data = data;
        this.estado = estado;
        this.morada = morada;
        this.codigoPostal = codigoPostal;
        this.localidade = localidade;
        this.pagamento = pagamento;
        this.portes = portes;
        this.total = total;
        this.linhas = linhas;
    }

    public int getId() {
        return id;
    }

    public String getData() {
        return data;
    }

    public String getEstado() {
        return estado;
    }

    public void setEstado(String estado) {
        this.estado = estado;
    }

    public String getMorada() {
        return morada;
    }

    public String getCodigoPostal() {
        return codigoPostal;
    }

    public String getLocalidade() {
        return localidade;
    }

    public String getPagamento() {
        return pagamento;
    }

    public double getPortes() {
        return portes;
    }

    public double getTotal() {
        return total;
    }

    public ArrayList<LinhaEncomenda> getLinhas() {
        return linhas;
    }
}