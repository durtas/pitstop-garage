package pt.ipleiria.pitstopgarage;

import android.content.Intent;
import android.os.Bundle;
import android.util.Patterns;
import android.view.View;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowCompat;
import androidx.core.view.WindowInsetsCompat;

import pt.ipleiria.pitstopgarage.databinding.ActivityLoginBinding;

public class LoginActivity extends AppCompatActivity {
    private ActivityLoginBinding binding;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        WindowCompat.enableEdgeToEdge(getWindow());
        binding = ActivityLoginBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());
        ViewCompat.setOnApplyWindowInsetsListener(binding.main, (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });
    }

    public void onClickLogin(View view) {
        String email = binding.etEmail.getText().toString();
        String password = binding.etPassword.getText().toString();

        if (!isEmailValido(email)) {
            binding.tilEmail.setError(getString(R.string.email_invalido));
            return;
        }
        binding.tilEmail.setError(null);

        if (!isPasswordValida(password)) {
            binding.tilPassword.setError(getString(R.string.password_invalida));
            return;
        }
        binding.tilPassword.setError(null);

        Toast.makeText(this, R.string.login_valido, Toast.LENGTH_SHORT).show();
    }

    public void onClickCriarConta(View view) {
        Intent intent = new Intent(this, RegistoActivity.class);
        startActivity(intent);
    }

    public void onClickConfiguracoes(View view) {
        Intent intent = new Intent(this, ConfiguracoesActivity.class);
        startActivity(intent);
    }

    private boolean isEmailValido(String email) {
        return Patterns.EMAIL_ADDRESS.matcher(email).matches();
    }

    private boolean isPasswordValida(String password) {
        return password.length() >= 8;
    }
}