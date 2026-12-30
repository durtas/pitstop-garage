package pt.ipleiria.pitstopgarage.utils;

import java.util.Locale;

public class Formato {
    public static String preco(double valor) {
        return String.format(Locale.forLanguageTag("pt-PT"), "%.2f €", valor);
    }
}