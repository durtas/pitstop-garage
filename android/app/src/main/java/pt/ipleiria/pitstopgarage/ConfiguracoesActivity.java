package pt.ipleiria.pitstopgarage;

import android.content.Context;
import android.content.SharedPreferences;
import android.os.Bundle;
import android.util.Patterns;
import android.view.View;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowCompat;
import androidx.core.view.WindowInsetsCompat;

import pt.ipleiria.pitstopgarage.databinding.ActivityConfiguracoesBinding;

public class ConfiguracoesActivity extends AppCompatActivity {
    public static final String PREFERENCIAS = "PREFERENCIAS_PITSTOP";
    public static final String SERVIDOR = "SERVIDOR";
    public static final String SERVIDOR_OMISSAO = "http://10.0.2.2:8080";

    private ActivityConfiguracoesBinding binding;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        WindowCompat.enableEdgeToEdge(getWindow());
        binding = ActivityConfiguracoesBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());
        setSupportActionBar(binding.toolbar);
        getSupportActionBar().setDisplayHomeAsUpEnabled(true);
        ViewCompat.setOnApplyWindowInsetsListener(binding.main, (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        SharedPreferences preferencias = getSharedPreferences(PREFERENCIAS, Context.MODE_PRIVATE);
        binding.etServidor.setText(preferencias.getString(SERVIDOR, SERVIDOR_OMISSAO));
    }

    public void onClickGuardar(View view) {
        String servidor = binding.etServidor.getText().toString().trim();
        if (servidor.endsWith("/")) {
            servidor = servidor.substring(0, servidor.length() - 1);
        }

        if (!servidor.startsWith("http") || !Patterns.WEB_URL.matcher(servidor).matches()) {
            binding.tilServidor.setError(getString(R.string.servidor_invalido));
            return;
        }
        binding.tilServidor.setError(null);

        SharedPreferences preferencias = getSharedPreferences(PREFERENCIAS, Context.MODE_PRIVATE);
        SharedPreferences.Editor editor = preferencias.edit();
        editor.putString(SERVIDOR, servidor);
        editor.apply();

        Toast.makeText(this, R.string.servidor_guardado, Toast.LENGTH_SHORT).show();
        finish();
    }

    @Override
    public boolean onSupportNavigateUp() {
        finish();
        return true;
    }
}