package pt.ipleiria.pitstopgarage.adaptadores;

import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import java.util.ArrayList;

import pt.ipleiria.pitstopgarage.R;
import pt.ipleiria.pitstopgarage.databinding.ItemListaCarrinhoBinding;
import pt.ipleiria.pitstopgarage.listeners.OnLinhaCarrinhoListener;
import pt.ipleiria.pitstopgarage.modelo.LinhaCarrinho;
import pt.ipleiria.pitstopgarage.utils.Formato;

public class ListaCarrinhoAdaptador extends RecyclerView.Adapter<ListaCarrinhoAdaptador.ItemViewHolder> {
    private ArrayList<LinhaCarrinho> listaLinhas;
    private OnLinhaCarrinhoListener listener;

    public ListaCarrinhoAdaptador(ArrayList<LinhaCarrinho> listaLinhas, OnLinhaCarrinhoListener listener) {
        this.listaLinhas = listaLinhas;
        this.listener = listener;
    }

    @NonNull
    @Override
    public ItemViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        ItemListaCarrinhoBinding binding = ItemListaCarrinhoBinding.inflate(LayoutInflater.from(parent.getContext()), parent, false);
        return new ItemViewHolder(binding);
    }

    @Override
    public void onBindViewHolder(@NonNull ItemViewHolder holder, int position) {
        holder.bind(listaLinhas.get(position));
    }

    @Override
    public int getItemCount() {
        return listaLinhas.size();
    }

    public class ItemViewHolder extends RecyclerView.ViewHolder {
        private final ItemListaCarrinhoBinding binding;

        public ItemViewHolder(ItemListaCarrinhoBinding binding) {
            super(binding.getRoot());
            this.binding = binding;
        }

        public void bind(LinhaCarrinho linha) {
            binding.tvNome.setText(linha.getPeca().getNome());
            binding.tvQuantidade.setText(binding.getRoot().getContext().getString(R.string.quantidade_preco,
                    linha.getQuantidade(), Formato.preco(linha.getPeca().getPreco())));
            binding.tvSubtotal.setText(Formato.preco(linha.getSubtotal()));

            binding.btnRemover.setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View view) {
                    listener.onRemoverLinha(linha);
                }
            });
        }
    }
}