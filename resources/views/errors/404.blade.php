@extends('layouts.layout')

@section('content')

<section class="flex flex-col items-center text-black font-bold font-sans rtl">

 
    {{-- Título OOPS con imagen recortada --}}
        <h1 
            class="text-[100px] md:text-[160px] font-extrabold text-transparent bg-clip-text bg-center bg-cover drop-shadow-lg"
            style="background-image: url('{{ Vite::asset("resources/images/interfaz/Marcap.jpg") }}');"
        >
            Oops!
        </h1>

    <p class="text-xl text-white mb-3">
      La página que buscabas no se encuentra o esta fuera de servicio
    </p>
    <p class="text-sm text-black mb-6">Desarrollado por el departamento de Informatica Yaman Kutx RL</p>
    <p class="text-sm text-black mb-6">RECO Nov 2025</p>
    <a href="{{ url('/') }}" class="bg-white text-black text-2xl font-extrabold py-2 px-6 rounded-full shadow-[0px_20px_70px_4px_rgba(0,0,0,0.1),_inset_7px_33px_0px_#fff300] transition-transform duration-300 hover:translate-y-[-13px] hover:shadow-[0_35px_90px_4px_rgba(0,0,0,0.3),_inset_0px_0_0_3px_black]">
      Regresar a Inicio
    </a>




</section>

@endsection
