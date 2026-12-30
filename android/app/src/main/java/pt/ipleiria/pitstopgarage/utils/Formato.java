package pt.ipleiria.pitstopgarage.utils;

import android.content.Context;

import java.text.ParseException;
import java.text.SimpleDateFormat;
import java.util.Date;
import java.util.Locale;

import pt.ipleiria.pitstopgarage.R;

public class Formato {
    public static String preco(double valor) {
        return String.format(Locale.forLanguageTag("pt-PT"), "%.2f €", valor);
    }

    public static String data(String data) {
        try {
            Date d = new SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault()).parse(data);
            return new SimpleDateFormat("dd/MM/yyyy HH:mm", Locale.getDefault()).format(d);
        } catch (ParseException e) {
            return data;
        }
    }

    public static String estado(Context context, String estado) {
        switch (estado) {
            case "pendente":
                return context.getString(R.string.estado_pendente);
            case "paga":
                return context.getString(R.string.estado_paga);
            case "enviada":
                return context.getString(R.string.estado_enviada);
            case "entregue":
                return context.getString(R.string.estado_entregue);
            case "cancelada":
                return context.getString(R.string.estado_cancelada);
            default:
                return estado;
        }
    }

    public static String pagamento(Context context, String pagamento) {
        switch (pagamento) {
            case "mbway":
                return context.getString(R.string.mbway);
            case "multibanco":
                return context.getString(R.string.multibanco);
            case "cobranca":
                return context.getString(R.string.cobranca);
            default:
                return pagamento;
        }
    }
}