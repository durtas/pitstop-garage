package pt.ipleiria.pitstopgarage.adaptadores;

import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import java.util.ArrayList;
import java.util.Locale;

import pt.ipleiria.pitstopgarage.databinding.ItemListaPecaBinding;
import pt.ipleiria.pitstopgarage.listeners.OnPecaClickListener;
import pt.ipleiria.pitstopgarage.modelo.Peca;
import pt.ipleiria.pitstopgarage.utils.Formato;

public class ListaPecasAdaptador extends RecyclerView.Adapter<ListaPecasAdaptador.ItemViewHolder> {
    private ArrayList<Peca> listaPecas;
    private OnPecaClickListener listener;

    public ListaPecasAdaptador(ArrayList<Peca> listaPecas, OnPecaClickListener listener) {
        this.listaPecas = listaPecas;
        this.listener = listener;
    }

    @NonNull
    @Override
    public ItemViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        ItemListaPecaBinding binding = ItemListaPecaBinding.inflate(LayoutInflater.from(parent.getContext()), parent, false);
        return new ItemViewHolder(binding);
    }

    @Override
    public void onBindViewHolder(@NonNull ItemViewHolder holder, int position) {
        Peca peca = listaPecas.get(position);
        holder.bind(peca);
    }

    @Override
    public int getItemCount() {
        return listaPecas.size();
    }

    public class ItemViewHolder extends RecyclerView.ViewHolder {
        private final ItemListaPecaBinding binding;

        public ItemViewHolder(ItemListaPecaBinding binding) {
            super(binding.getRoot());
            this.binding = binding;
        }

        public void bind(Peca peca) {
            binding.tvNome.setText(peca.getNome());
            binding.tvMarca.setText(peca.getMarca() + " · " + peca.getReferencia());
            binding.tvPreco.setText(Formato.preco(peca.getPreco()));
            binding.getRoot().setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View view) {
                    listener.onPecaClick(peca);
                }
            });
        }
    }
}