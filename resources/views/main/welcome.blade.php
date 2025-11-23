@extends('base.base')
@section('base')
<div class="bg-success bg-gradient">
    <div class="container" style="padding-top: 2%; padding-bottom: 2%">
        <div class="row">
            <div class="col-2"></div>
            <div class="col text-center border border-dark rounded-3 opacity-75" style="background-color: Silver;">
                <p class="fs-2 text-dark" style="margin-bottom: 3vh;">Выберите файл</p>
                <div class="container">
                    <div class="row">
                        <div class="col-sm"></div>
                        <div class="col-sm">
                            <form method="POST" enctype="multipart/form-data" action="{{ route('file.upload') }}">
                                @csrf
                                <div class="form-group">
                                    <input type="file" name="file" class="form-control-file" id="file" style="margin-bottom: 5vh;">
                                    <button type="submit" class="btn btn-primary" style="margin-bottom: 5vh;">Submit</button>
                                </div>
                            </form>
                            @if(isset($isCorrect))
                                <p>Не тот файл</p>
                            @endif
                        </div>
                        <div class="col-sm"></div>
                    </div>
                </div>
            </div>
            <div class="col-2"></div>
        </div>
    </div>
</div>
@endsection