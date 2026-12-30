package pt.ipleiria.pitstopgarage;

import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.Toast;

import androidx.fragment.app.Fragment;
import androidx.recyclerview.widget.LinearLayoutManager;

import pt.ipleiria.pitstopgarage.adaptadores.ListaPecasAdaptador;
import pt.ipleiria.pitstopgarage.databinding.FragmentCatalogoBinding;
import pt.ipleiria.pitstopgarage.listeners.OnPecaClickListener;
import pt.ipleiria.pitstopgarage.modelo.Peca;
import pt.ipleiria.pitstopgarage.modelo.SingletonGestorLoja;

public class CatalogoFragment extends Fragment implements OnPecaClickListener {
    private FragmentCatalogoBinding binding;

    public CatalogoFragment() {
    }

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container, Bundle savedInstanceState) {
        binding = FragmentCatalogoBinding.inflate(inflater, container, false);

        ListaPecasAdaptador adaptador = new ListaPecasAdaptador(SingletonGestorLoja.getInstance().getPecas(), this);
        binding.rvPecas.setLayoutManager(new LinearLayoutManager(requireContext()));
        binding.rvPecas.setAdapter(adaptador);

        return binding.getRoot();
    }

    @Override
    public void onPecaClick(Peca peca) {
        Intent intent = new Intent(requireContext(), DetalhesPecaActivity.class);
        intent.putExtra(DetalhesPecaActivity.ID_PECA, peca.getId());
        startActivity(intent);
    }
}