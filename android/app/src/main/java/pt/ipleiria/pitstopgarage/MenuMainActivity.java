package pt.ipleiria.pitstopgarage;

import android.content.Context;
import android.content.Intent;
import android.content.SharedPreferences;
import android.os.Bundle;
import android.view.MenuItem;
import android.view.View;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.appcompat.app.ActionBarDrawerToggle;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.content.ContextCompat;
import androidx.core.view.GravityCompat;
import androidx.fragment.app.Fragment;

import com.google.android.material.navigation.NavigationView;

import pt.ipleiria.pitstopgarage.databinding.ActivityMenuMainBinding;

public class MenuMainActivity extends AppCompatActivity {
    public static final String EMAIL = "EMAIL";

    private ActivityMenuMainBinding binding;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        binding = ActivityMenuMainBinding.inflate(getLayoutInflater());
        setContentView(binding.getRoot());

        carregarToolbar();
        carregarCabecalho();

        binding.navigationView.setNavigationItemSelectedListener(new NavigationView.OnNavigationItemSelectedListener() {
            @Override
            public boolean onNavigationItemSelected(@NonNull MenuItem menuItem) {
                return selecionarItemMenu(menuItem);
            }
        });

        selecionarItemMenu(binding.navigationView.getMenu().findItem(R.id.navCatalogo));
    }

    private void carregarToolbar() {
        setSupportActionBar(binding.toolbar);
        ActionBarDrawerToggle drawerToggle = new ActionBarDrawerToggle(this,
                binding.drawerLayout, binding.toolbar, R.string.menu_abrir, R.string.menu_fechar);
        binding.drawerLayout.addDrawerListener(drawerToggle);
        drawerToggle.syncState();
        drawerToggle.getDrawerArrowDrawable().setColor(ContextCompat.getColor(this, android.R.color.white));
    }

    private void carregarCabecalho() {
        SharedPreferences preferencias = getSharedPreferences(ConfiguracoesActivity.PREFERENCIAS, Context.MODE_PRIVATE);
        String email = getIntent().getStringExtra(EMAIL);

        if (email != null) {
            SharedPreferences.Editor editor = preferencias.edit();
            editor.putString(EMAIL, email);
            editor.apply();
        } else {
            email = preferencias.getString(EMAIL, "");
        }

        View cabecalho = binding.navigationView.getHeaderView(0);
        TextView tvEmail = cabecalho.findViewById(R.id.tvEmail);
        tvEmail.setText(email);
    }

    private boolean selecionarItemMenu(MenuItem menuItem) {
        int id = menuItem.getItemId();

        if (id == R.id.navCatalogo) {
            carregarFragmento(new CatalogoFragment());
        } else if (id == R.id.navCarrinho) {
            carregarFragmento(new CarrinhoFragment());
        } else if (id == R.id.navEncomendas) {
            carregarFragmento(new EncomendasFragment());
        } else if (id == R.id.navConfiguracoes) {
            startActivity(new Intent(this, ConfiguracoesActivity.class));
            binding.drawerLayout.closeDrawer(GravityCompat.START);
            return false;
        } else if (id == R.id.navSair) {
            startActivity(new Intent(this, LoginActivity.class));
            finish();
            return false;
        }

        setTitle(menuItem.getTitle());
        menuItem.setChecked(true);
        binding.drawerLayout.closeDrawer(GravityCompat.START);
        return true;
    }

    private void carregarFragmento(Fragment fragment) {
        getSupportFragmentManager()
                .beginTransaction()
                .setReorderingAllowed(true)
                .replace(R.id.fragmentContainer, fragment)
                .commit();
    }
}