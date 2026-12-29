package pt.ipleiria.pitstopgarage;

import android.os.Bundle;
import android.util.Patterns;
import android.view.View;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowCompat;
import androidx.core.view.WindowInsetsCompat;

import pt.ipleiria.pitstopgarage.databinding.ActivityRegistoBinding;

public class RegistoActivity extends AppCompatActivity {
    private ActivityRegistoBinding binding;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        WindowCompat.enableEdgeToEdge(getWindow());
        binding = ActivityRegistoBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());
        setSupportActionBar(binding.toolbar);
        getSupportActionBar().setDisplayHomeAsUpEnabled(true);
        ViewCompat.setOnApplyWindowInsetsListener(binding.main, (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });
    }

    public void onClickRegistar(View view) {
        String nome = binding.etNome.getText().toString().trim();
        String email = binding.etEmail.getText().toString().trim();
        String password = binding.etPassword.getText().toString();
        String telefone = binding.etTelefone.getText().toString().trim();
        String nif = binding.etNif.getText().toString().trim();

        if (nome.isEmpty()) {
            binding.tilNome.setError(getString(R.string.nome_obrigatorio));
            return;
        }
        binding.tilNome.setError(null);

        if (!Patterns.EMAIL_ADDRESS.matcher(email).matches()) {
            binding.tilEmail.setError(getString(R.string.email_invalido));
            return;
        }
        binding.tilEmail.setError(null);

        if (password.length() < 8) {
            binding.tilPassword.setError(getString(R.string.password_invalida));
            return;
        }
        binding.tilPassword.setError(null);

        if (!telefone.isEmpty() && !telefone.matches("\\d{9}")) {
            binding.tilTelefone.setError(getString(R.string.telefone_invalido));
            return;
        }
        binding.tilTelefone.setError(null);

        if (!nif.isEmpty() && !nif.matches("\\d{9}")) {
            binding.tilNif.setError(getString(R.string.nif_invalido));
            return;
        }
        binding.tilNif.setError(null);

        Toast.makeText(this, R.string.registo_valido, Toast.LENGTH_SHORT).show();
    }
}