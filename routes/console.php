<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('ika:about', function () { $this->comment('IKA UNSIA portal ready.'); })->purpose('Display IKA UNSIA portal status');
