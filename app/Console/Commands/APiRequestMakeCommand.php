<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;

// class APiRequestMakeCommand extends Command
class APiRequestMakeCommand extends GeneratorCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'app:a-pi-request-make-command';
    protected $signature = 'make:apiRequest {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'create a new api request class';

    protected function getStub(){
        return __DIR__ .'/stubs/api-request.stub';
    }

    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace . '/Http/ApiRequests';
    }

}
