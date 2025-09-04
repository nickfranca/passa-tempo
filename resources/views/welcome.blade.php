@extends('layouts.app')

@section('title', 'Instituto Indoor')

@section('content')

    <!-- Hero -->
    <section id="hero" class="hero">
        <div class="container">
            <h1 class="display-4 fw-bold">Cuidando da sua saúde com inovação</h1>
            <p class="lead">Especialistas em ortopedia, dor e medicina regenerativa</p>
            <a href="#contato" class="btn btn-indoor btn-lg mt-3">Agende sua consulta</a>
        </div>
    </section>

    <!-- Sobre -->
    <section id="sobre" class="bg-light text-center">
        <div class="container">
            <h2 class="mb-4">Sobre Nós</h2>
            <p class="lead">
                O Instituto Indoor é referência no tratamento de dores da coluna, ombro, quadril e joelho.
                Nossa missão é oferecer cuidado inovador, humano e de alta qualidade.
            </p>
        </div>
    </section>

    <!-- Tratamentos -->
    <section id="tratamentos">
        <div class="container text-center">
            <h2 class="mb-5">Tratamentos</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card p-3">
                        <h4>Medicina Regenerativa</h4>
                        <p>Terapias avançadas com células-tronco e PRP.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card p-3">
                        <h4>Bloqueios da Coluna</h4>
                        <p>Procedimentos minimamente invasivos para alívio da dor.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card p-3">
                        <h4>Laser de Alta Intensidade</h4>
                        <p>Tecnologia de ponta para recuperação rápida.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contato -->
    <section id="contato" class="" style="background-color: #2c2c2c;
            color: #f5fafd;">
        <div class="container">
            <h2 class="text-center mb-4">Fale Conosco</h2>
            <form class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nome</label>
                    <input type="text" class="form-control" placeholder="Seu nome">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" placeholder="Seu email">
                </div>
                <div class="col-12">
                    <label class="form-label">Mensagem</label>
                    <textarea class="form-control" rows="5" placeholder="Escreva sua mensagem"></textarea>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-indoor">Enviar</button>
                </div>
            </form>
        </div>
    </section>

@endsection
