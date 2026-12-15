@extends('layouts.app')

@section('title', 'Struktur Organisasi')

@section('content')

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">{{ __('Beranda') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ __('Tentang KEP') }}</span>
                <span aria-hidden="true">/</span>
                <span>{{ __('Struktur Organisasi') }}</span>
            </p>
            <h1 class="page-title">{{ __('Struktur Organisasi') }}</h1>
            <p class="page-lead">
                {{ __('Susunan organisasi Komite Etik Penelitian Politeknik Negeri Jakarta.') }}
            </p>
        </div>
    </section>

    <section class="org-section">
        <div class="shell">
            <div class="org-tree">
                <ul>
                    @include('partials.org-node', ['node' => $structure])
                </ul>
            </div>
        </div>
    </section>

@endsection