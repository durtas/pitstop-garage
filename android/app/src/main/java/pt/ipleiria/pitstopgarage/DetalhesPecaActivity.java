package pt.ipleiria.pitstopgarage;

import android.os.Bundle;

import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowCompat;
import androidx.core.view.WindowInsetsCompat;

import java.util.Locale;

import pt.ipleiria.pitstopgarage.databinding.ActivityDetalhesPecaBinding;
import pt.ipleiria.pitstopgarage.modelo.Peca;
import pt.ipleiria.pitstopgarage.modelo.SingletonGestorLoja;

public class DetalhesPecaActivity extends AppCompatActivity {
    public static final String ID_PECA = "ID_PECA";

    private ActivityDetalhesPecaBinding binding;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        WindowCompat.enableEdgeToEdge(getWindow());
        binding = ActivityDetalhesPecaBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());
        setSupportActionBar(binding.toolbar);
        getSupportActionBar().setDisplayHomeAsUpEnabled(true);
        ViewCompat.setOnApplyWindowInsetsListener(binding.main, (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        int idPeca = getIntent().getIntExtra(ID_PECA, 0);
        Peca peca = SingletonGestorLoja.getInstance().getPeca(idPeca);
        if (peca == null) {
            finish();
            return;
        }
        carregarPeca(peca);
    }

    private void carregarPeca(Peca peca) {
        setTitle(getString(R.string.detalhes, peca.getNome()));
        binding.tvNome.setText(peca.getNome());
        binding.tvMarca.setText(peca.getMarca() + " · " + peca.getReferencia());
        binding.tvPreco.setText(String.format(Locale.forLanguageTag("pt-PT"), "%.2f €", peca.getPreco()));
        binding.tvDescricao.setText(peca.getDescricao());

        if (peca.getStock() > 0) {
            binding.tvStock.setText(getString(R.string.em_stock, peca.getStock()));
        } else {
            binding.tvStock.setText(R.string.esgotado);
        }
    }

    @Override
    public boolean onSupportNavigateUp() {
        finish();
        return true;
    }
}