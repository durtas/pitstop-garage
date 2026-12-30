package pt.ipleiria.pitstopgarage;

import android.content.DialogInterface;
import android.os.Bundle;
import android.view.View;
import android.widget.Toast;

import androidx.appcompat.app.AlertDialog;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowCompat;
import androidx.core.view.WindowInsetsCompat;

import pt.ipleiria.pitstopgarage.databinding.ActivityDetalhesEncomendaBinding;
import pt.ipleiria.pitstopgarage.databinding.ItemLinhaEncomendaBinding;
import pt.ipleiria.pitstopgarage.modelo.Encomenda;
import pt.ipleiria.pitstopgarage.modelo.LinhaEncomenda;
import pt.ipleiria.pitstopgarage.modelo.SingletonGestorLoja;
import pt.ipleiria.pitstopgarage.utils.Formato;

public class DetalhesEncomendaActivity extends AppCompatActivity {
    public static final String ID_ENCOMENDA = "ID_ENCOMENDA";
    private ActivityDetalhesEncomendaBinding binding;
    private Encomenda encomenda;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        WindowCompat.enableEdgeToEdge(getWindow());
        binding = ActivityDetalhesEncomendaBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());
        setSupportActionBar(binding.toolbar);
        getSupportActionBar().setDisplayHomeAsUpEnabled(true);
        ViewCompat.setOnApplyWindowInsetsListener(binding.main, (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        int id = getIntent().getIntExtra(ID_ENCOMENDA, 0);
        encomenda = SingletonGestorLoja.getInstance().getEncomenda(id);
        if (encomenda == null) {
            finish();
            return;
        }
        carregarEncomenda();
    }

    private void carregarEncomenda() {
        setTitle(getString(R.string.encomenda_numero, encomenda.getId()));
        binding.tvData.setText(Formato.data(encomenda.getData()));
        binding.tvEstado.setText(Formato.estado(this, encomenda.getEstado()));

        binding.layoutLinhas.removeAllViews();
        for (LinhaEncomenda linha : encomenda.getLinhas()) {
            ItemLinhaEncomendaBinding item = ItemLinhaEncomendaBinding.inflate(getLayoutInflater(), binding.layoutLinhas, true);
            item.tvDescricao.setText(getString(R.string.quantidade_preco, linha.getQuantidade(), linha.getNome()));
            item.tvSubtotal.setText(Formato.preco(linha.getSubtotal()));
        }

        binding.tvPortes.setText(Formato.preco(encomenda.getPortes()));
        binding.tvTotal.setText(Formato.preco(encomenda.getTotal()));
        binding.tvMorada.setText(encomenda.getMorada() + "\n" + encomenda.getCodigoPostal() + " " + encomenda.getLocalidade());
        binding.tvPagamento.setText(Formato.pagamento(this, encomenda.getPagamento()));

        if (encomenda.getEstado().equals("pendente")) {
            binding.btnCancelar.setVisibility(View.VISIBLE);
        } else {
            binding.btnCancelar.setVisibility(View.GONE);
        }
    }

    public void onClickCancelar(View view) {
        new AlertDialog.Builder(this)
                .setTitle(R.string.cancelar_encomenda)
                .setMessage(getString(R.string.cancelar_encomenda_confirmar, encomenda.getId()))
                .setPositiveButton(R.string.cancelar_encomenda, new DialogInterface.OnClickListener() {
                    @Override
                    public void onClick(DialogInterface dialog, int which) {
                        SingletonGestorLoja.getInstance().cancelarEncomenda(encomenda.getId());
                        Toast.makeText(DetalhesEncomendaActivity.this, R.string.encomenda_cancelada, Toast.LENGTH_SHORT).show();
                        carregarEncomenda();
                    }
                })
                .setNegativeButton(R.string.voltar, null)
                .show();
    }

    @Override
    public boolean onSupportNavigateUp() {
        finish();
        return true;
    }
}