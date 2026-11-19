<script setup>
import {ref} from "vue";

let nextId = 0;
function criarFileira() {
  return {
    id: ++nextId,
    name: `Item ${nextId}`
  };
}

const dados = ref(Array.from({ length: 5 }, criarFileira));
</script>

<template>
  <div class="container py-5">
    <h1>Lista Simples</h1>

    <TransitionGroup name="lista" tag="ul" class="list-group list-group-flush mb-3 overflow-auto" style="height: 20rem;" appear>
      <li class="list-group-item" v-for="item in dados" :key="item.id">{{ item.name }}</li>
    </TransitionGroup>

    <button class="btn btn-outline-danger btn-sm me-2" @click="dados.pop()"> Remover último item </button>
    <button class="btn btn-secondary btn-sm" @click="dados.push(criarFileira())"> Adicionar Item! </button>
  </div>
</template>

<style scoped>
.lista-enter-active,
.lista-leave-active {
  transition: all 300ms ease;
}

.lista-enter-from,
.lista-leave-to {
  transform: translateX(-40px);
  opacity: 0;
}
</style>