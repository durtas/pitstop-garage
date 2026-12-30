package pt.ipleiria.pitstopgarage.adaptadores;

import android.content.Context;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import java.util.ArrayList;

import pt.ipleiria.pitstopgarage.R;
import pt.ipleiria.pitstopgarage.databinding.ItemListaEncomendaBinding;
import pt.ipleiria.pitstopgarage.listeners.OnEncomendaClickListener;
import pt.ipleiria.pitstopgarage.modelo.Encomenda;
import pt.ipleiria.pitstopgarage.utils.Formato;

public class ListaEncomendasAdaptador extends RecyclerView.Adapter<ListaEncomendasAdaptador.ItemViewHolder> {
    private ArrayList<Encomenda> encomendas;
    private OnEncomendaClickListener listener;

    public ListaEncomendasAdaptador(ArrayList<Encomenda> encomendas, OnEncomendaClickListener listener) {
        this.encomendas = encomendas;
        this.listener = listener;
    }

    @NonNull
    @Override
    public ItemViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        ItemListaEncomendaBinding binding = ItemListaEncomendaBinding.inflate(LayoutInflater.from(parent.getContext()), parent, false);
        return new ItemViewHolder(binding);
    }

    @Override
    public void onBindViewHolder(@NonNull ItemViewHolder holder, int position) {
        holder.bind(encomendas.get(position));
    }

    @Override
    public int getItemCount() {
        return encomendas.size();
    }

    public class ItemViewHolder extends RecyclerView.ViewHolder {
        private ItemListaEncomendaBinding binding;

        public ItemViewHolder(ItemListaEncomendaBinding binding) {
            super(binding.getRoot());
            this.binding = binding;
        }

        public void bind(Encomenda encomenda) {
            Context context = binding.getRoot().getContext();
            binding.tvNumero.setText(context.getString(R.string.encomenda_numero, encomenda.getId()));
            binding.tvTotal.setText(Formato.preco(encomenda.getTotal()));
            binding.tvData.setText(Formato.data(encomenda.getData()));
            binding.tvEstado.setText(Formato.estado(context, encomenda.getEstado()));

            binding.getRoot().setOnClickListener(new View.OnClickListener() {
                @Override
                public void onClick(View view) {
                    listener.onEncomendaClick(encomenda);
                }
            });
        }
    }
}