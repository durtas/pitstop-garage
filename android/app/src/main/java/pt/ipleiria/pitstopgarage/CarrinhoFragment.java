package pt.ipleiria.pitstopgarage;

import android.content.DialogInterface;
import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import androidx.appcompat.app.AlertDialog;
import androidx.fragment.app.Fragment;
import androidx.recyclerview.widget.LinearLayoutManager;

import java.util.ArrayList;

import pt.ipleiria.pitstopgarage.adaptadores.ListaCarrinhoAdaptador;
import pt.ipleiria.pitstopgarage.databinding.FragmentCarrinhoBinding;
import pt.ipleiria.pitstopgarage.listeners.OnLinhaCarrinhoListener;
import pt.ipleiria.pitstopgarage.modelo.LinhaCarrinho;
import pt.ipleiria.pitstopgarage.modelo.SingletonGestorLoja;
import pt.ipleiria.pitstopgarage.utils.Formato;

public class CarrinhoFragment extends Fragment implements OnLinhaCarrinhoListener {
    private FragmentCarrinhoBinding binding;

    public CarrinhoFragment() {
    }

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container, Bundle savedInstanceState) {
        binding = FragmentCarrinhoBinding.inflate(inflater, container, false);
        binding.rvCarrinho.setLayoutManager(new LinearLayoutManager(requireContext()));

        binding.btnFinalizar.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View view) {
                startActivity(new Intent(requireContext(), FinalizarEncomendaActivity.class));
            }
        });

        return binding.getRoot();
    }

    @Override
    public void onResume() {
        super.onResume();
        atualizarCarrinho();
    }

    private void atualizarCarrinho() {
        ArrayList<LinhaCarrinho> carrinho = SingletonGestorLoja.getInstance().getCarrinho();
        binding.rvCarrinho.setAdapter(new ListaCarrinhoAdaptador(carrinho, this));
        binding.tvTotal.setText(Formato.preco(SingletonGestorLoja.getInstance().getTotalCarrinho()));

        if (carrinho.isEmpty()) {
            binding.tvVazio.setVisibility(View.VISIBLE);
            binding.layoutTotal.setVisibility(View.GONE);
        } else {
            binding.tvVazio.setVisibility(View.GONE);
            binding.layoutTotal.setVisibility(View.VISIBLE);
        }
    }

    @Override
    public void onRemoverLinha(LinhaCarrinho linha) {
        new AlertDialog.Builder(requireContext())
                .setTitle(R.string.remover_peca)
                .setMessage(getString(R.string.remover_peca_confirmar, linha.getPeca().getNome()))
                .setPositiveButton(R.string.remover, new DialogInterface.OnClickListener() {
                    @Override
                    public void onClick(DialogInterface dialog, int which) {
                        SingletonGestorLoja.getInstance().removerDoCarrinho(linha.getId());
                        atualizarCarrinho();
                    }
                })
                .setNegativeButton(R.string.cancelar, null)
                .show();
    }
}