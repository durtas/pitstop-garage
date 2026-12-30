package pt.ipleiria.pitstopgarage;

import android.os.Bundle;
import android.view.View;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowCompat;
import androidx.core.view.WindowInsetsCompat;

import java.util.Locale;

import pt.ipleiria.pitstopgarage.databinding.ActivityDetalhesPecaBinding;
import pt.ipleiria.pitstopgarage.modelo.Peca;
import pt.ipleiria.pitstopgarage.modelo.SingletonGestorLoja;
import pt.ipleiria.pitstopgarage.utils.Formato;

public class DetalhesPecaActivity extends AppCompatActivity {
    public static final String ID_PECA = "ID_PECA";

    private ActivityDetalhesPecaBinding binding;
    private Peca peca;
    private int quantidade = 1;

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
        peca = SingletonGestorLoja.getInstance().getPeca(idPeca);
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
        binding.tvPreco.setText(Formato.preco(peca.getPreco()));
        binding.tvDescricao.setText(peca.getDescricao());
        binding.tvQuantidade.setText(String.valueOf(quantidade));

        if (peca.getStock() > 0) {
            binding.tvStock.setText(getString(R.string.em_stock, peca.getStock()));
        } else {
            binding.tvStock.setText(R.string.esgotado);
            binding.btnMenos.setEnabled(false);
            binding.btnMais.setEnabled(false);
            binding.btnAdicionar.setEnabled(false);
        }
    }

    public void onClickMenos(View view) {
        if (quantidade > 1) {
            quantidade--;
            binding.tvQuantidade.setText(String.valueOf(quantidade));
        }
    }

    public void onClickMais(View view) {
        if (quantidade < peca.getStock()) {
            quantidade++;
            binding.tvQuantidade.setText(String.valueOf(quantidade));
        }
    }

    public void onClickAdicionar(View view) {
        SingletonGestorLoja.getInstance().adicionarAoCarrinho(peca, quantidade);
        Toast.makeText(this, R.string.adicionado_carrinho, Toast.LENGTH_SHORT).show();
        finish();
    }

    @Override
    public boolean onSupportNavigateUp() {
        finish();
        return true;
    }
}