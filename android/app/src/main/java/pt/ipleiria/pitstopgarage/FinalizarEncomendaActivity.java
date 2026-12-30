package pt.ipleiria.pitstopgarage;

import android.os.Bundle;
import android.view.View;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowCompat;
import androidx.core.view.WindowInsetsCompat;

import pt.ipleiria.pitstopgarage.databinding.ActivityFinalizarEncomendaBinding;
import pt.ipleiria.pitstopgarage.modelo.Encomenda;
import pt.ipleiria.pitstopgarage.modelo.SingletonGestorLoja;
import pt.ipleiria.pitstopgarage.utils.Formato;

public class FinalizarEncomendaActivity extends AppCompatActivity {
    private ActivityFinalizarEncomendaBinding binding;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        WindowCompat.enableEdgeToEdge(getWindow());
        binding = ActivityFinalizarEncomendaBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());
        setSupportActionBar(binding.toolbar);
        getSupportActionBar().setDisplayHomeAsUpEnabled(true);
        ViewCompat.setOnApplyWindowInsetsListener(binding.main, (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        preencherMorada();
        preencherResumo();
    }

    private void preencherMorada() {
        Encomenda ultima = SingletonGestorLoja.getInstance().getUltimaEncomenda();
        if (ultima != null) {
            binding.etMorada.setText(ultima.getMorada());
            binding.etCodigoPostal.setText(ultima.getCodigoPostal());
            binding.etLocalidade.setText(ultima.getLocalidade());
        }
    }

    private void preencherResumo() {
        double subtotal = SingletonGestorLoja.getInstance().getTotalCarrinho();
        binding.tvSubtotal.setText(Formato.preco(subtotal));
        binding.tvPortes.setText(Formato.preco(SingletonGestorLoja.PORTES));
        binding.tvTotal.setText(Formato.preco(subtotal + SingletonGestorLoja.PORTES));
    }

    public void onClickConfirmar(View view) {
        String morada = binding.etMorada.getText().toString().trim();
        String codigoPostal = binding.etCodigoPostal.getText().toString().trim();
        String localidade = binding.etLocalidade.getText().toString().trim();

        if (morada.isEmpty()) {
            binding.tilMorada.setError(getString(R.string.campo_obrigatorio));
            return;
        }
        binding.tilMorada.setError(null);

        if (!codigoPostal.matches("\\d{4}-\\d{3}")) {
            binding.tilCodigoPostal.setError(getString(R.string.codigo_postal_invalido));
            return;
        }
        binding.tilCodigoPostal.setError(null);

        if (localidade.isEmpty()) {
            binding.tilLocalidade.setError(getString(R.string.campo_obrigatorio));
            return;
        }
        binding.tilLocalidade.setError(null);

        String pagamento = "mbway";
        if (binding.rgPagamento.getCheckedRadioButtonId() == R.id.rbMultibanco) {
            pagamento = "multibanco";
        } else if (binding.rgPagamento.getCheckedRadioButtonId() == R.id.rbCobranca) {
            pagamento = "cobranca";
        }

        Encomenda encomenda = SingletonGestorLoja.getInstance().criarEncomenda(morada, codigoPostal, localidade, pagamento);
        Toast.makeText(this, getString(R.string.encomenda_criada, encomenda.getId()), Toast.LENGTH_LONG).show();
        finish();
    }

    @Override
    public boolean onSupportNavigateUp() {
        finish();
        return true;
    }
}