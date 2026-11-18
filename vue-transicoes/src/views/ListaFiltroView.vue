<script setup>
import {computed, ref} from "vue";

const dados = ref(null);
fetch('https://dummyjson.com/products')
  .then(res => res.json())
  .then(json => dados.value = json.products);

const searchQuery = ref('');

const dadosFiltrados = computed(() => {
  if(searchQuery.value === '')
    return dados.value;

  return dados.value.filter((el) => (new RegExp(RegExp.escape(searchQuery.value), 'gi')).test(el.title))
});

function onBeforeLeave(el) {
  el.style.top = `${el.offsetTop}px`;
  el.style.left = `${el.offsetLeft}px`;
  el.style.width = `${el.offsetWidth}px`;
  el.style.height = `${el.offsetHeight}px`;
}
</script>

<template>
  <div class="container py-5">
    <h1>Lista com Filtro</h1>

    <div class="mb-3">
      <label for="search" class="form-label"> Pesquisar </label>
      <input type="text" class="form-control" id="search" name="search" v-model="searchQuery">
    </div>

    <template v-if="dados !== null">
      <TransitionGroup @before-leave="onBeforeLeave" name="lista" tag="ul" class="position-relative list-group list-group-flush mb-3 overflow-auto" style="height: 20rem;" appear>
        <li class="list-group-item" v-for="item in dadosFiltrados" :key="item.id">{{ item.title }}</li>
      </TransitionGroup>
    </template>
    <p v-else>Carregando...</p>
  </div>
</template>

<style scoped>
.lista-move,
.lista-enter-active,
.lista-leave-active {
  transition: all 500ms ease;
}

.lista-leave-active { position: absolute; }

.lista-enter-from,
.lista-leave-to {
  transform: translateX(-40px);
  opacity: 0;
}
</style>