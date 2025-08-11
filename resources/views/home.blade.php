@extends('layout')

@section('content')
<div class="flex min-h-screen items-center justify-center px-6 py-12 lg:px-8">

  <div class="w-full flex justify-center" x-data="login">

    <!-- Formulário -->
    <div
      x-show="!authenticated"
      class="w-full max-w-sm mx-auto"
    >
      <div class="text-center">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Your Company" class="mx-auto h-20 w-auto" />
        <h2 class="mt-5 text-2xl font-bold tracking-tight text-white">
          Logar na sua Conta
        </h2>

       {{-- Mostrar erro ao não logar com sucesso. 401 --}}
       <span class="text-red-400 bold" x-text="errorAuthentication"></span>
      </div>

      <form @submit.prevent="login" class="space-y-6 mt-6" >
        <!-- email -->
        <div>
          <label for="email" class="block text-sm font-medium text-gray-100">Email address</label>
          <input id="email" x-model="form.email" type="text" name="email" autocomplete="email"
                 class="mt-2 block w-full rounded-md bg-white/5 px-3 py-1.5 text-white placeholder-gray-500 focus:outline-indigo-500 sm:text-sm" />
                 {{-- Mostrar erro validação 422 --}}
                 <template x-if="errorsValidate?.email">
                  <span class="text-red-500 italic text-xs" x-text="errorsValidate.email"></span>
                 </template>
        </div>

        <!-- password -->
        <div>
          <label for="email" class="block text-sm font-medium text-gray-100">Password</label>
          <input id="password" x-model="form.password" type="password" name="password" autocomplete="current-password"
                 class="mt-2 block w-full rounded-md bg-white/5 px-3 py-1.5 text-white placeholder-gray-500 focus:outline-indigo-500 sm:text-sm" />
          {{-- Mostrar erro validação 422 --}}
                  <template x-if="errorsValidate?.password">
                  <span class="text-red-500 italic text-xs" x-text="errorsValidate.password"></span>
                 </template>
        </div>

        <!-- botão -->
        <button type="submit"
                class="w-full rounded-md bg-indigo-500 px-3 py-1.5 text-sm font-semibold text-white hover:bg-indigo-400 focus-visible:outline-indigo-500 cursor-pointer">
          {{-- Fazer loading --}}
          <template x-if="loading">
            <span>Aguarde...</span>
          </template>

          <template x-if="!loading">
            <span>Login</span>
          </template>
        </button>
      </form>
    </div>

    <!-- Mensagem de boas-vindas -->
    <div
      x-cloak
      x-show="authenticated"
      {{-- x-transition:enter.scale.1000 --}}
      x-transition:enter="transform transition duration-500"
      x-transition:enter-start="-translate-x-full opacity-0"
      x-transition:enter-end="translate-x-0 opacity-100"
      class="flex flex-col items-center justify-center bg-green-500 text-white p-8 rounded-lg shadow-md max-w-md text-center"
    >
    <template x-if="authenticated">
      <div x-data="countdown(5, '/')">
        <span class="text-2xl text-bold" x-text="count"></span>
      </div>
    </template>
      <h2 class="text-2xl font-bold mb-2">🎉 Bem-vindo!</h2>
      <p x-text="`Olá, ${name}! Você logou com sucesso.`"></p>
      <p class="text-white bold text-sm">Em 5 Segundos você será redirecionado para a página inicial</p>
    </div>

  </div>
</div>


@endsection