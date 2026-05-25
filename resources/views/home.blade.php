@extends('layouts.app')

@section('content')

    <x-navbar />

    @include('sections.hero')

    @include('sections.about')

    @include('sections.highlights')

    @include('sections.skills')

    @include('sections.experience')

    @include('sections.projects')

    @include('sections.contact')

@endsection