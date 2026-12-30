package pt.ipleiria.pitstopgarage;

import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import androidx.fragment.app.Fragment;
import androidx.recyclerview.widget.LinearLayoutManager;

import java.util.ArrayList;

import pt.ipleiria.pitstopgarage.adaptadores.ListaEncomendasAdaptador;
import pt.ipleiria.pitstopgarage.databinding.FragmentEncomendasBinding;
import pt.ipleiria.pitstopgarage.listeners.OnEncomendaClickListener;
import pt.ipleiria.pitstopgarage.modelo.Encomenda;
import pt.ipleiria.pitstopgarage.modelo.SingletonGestorLoja;

public class EncomendasFragment extends Fragment implements OnEncomendaClickListener {
    private FragmentEncomendasBinding binding;

    public EncomendasFragment() {
    }

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container, Bundle savedInstanceState) {
        binding = FragmentEncomendasBinding.inflate(inflater, container, false);
        binding.rvEncomendas.setLayoutManager(new LinearLayoutManager(requireContext()));
        return binding.getRoot();
    }

    @Override
    public void onResume() {
        super.onResume();
        ArrayList<Encomenda> encomendas = SingletonGestorLoja.getInstance().getEncomendas();
        binding.rvEncomendas.setAdapter(new ListaEncomendasAdaptador(encomendas, this));
        binding.tvVazio.setVisibility(encomendas.isEmpty() ? View.VISIBLE : View.GONE);
    }

    @Override
    public void onEncomendaClick(Encomenda encomenda) {
        Intent intent = new Intent(requireContext(), DetalhesEncomendaActivity.class);
        intent.putExtra(DetalhesEncomendaActivity.ID_ENCOMENDA, encomenda.getId());
        startActivity(intent);
    }
}