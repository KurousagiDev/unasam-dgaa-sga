<?php

namespace Appzcoder\CrudGenerator\Commands;

use File;
use Illuminate\Console\Command;

class CrudScriptCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'crud:script
                            {name : The name of the Crud.}
                            {--script-path= : The name of the view path.}
                            {--fields= : The fields name for the form.}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create script file for the Crud.';

    /**
     * Name of the Crud.
     *
     * @var string
     */
    protected $crudName = '';

    /**
     * The locale string.
     *
     * @var string
     */
    protected $locales;

    /**
     * Form's fields.
     *
     * @var array
     */
    protected $formFields = [];

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->viewDirectoryPath = config('crudgenerator.custom_template')
        ? config('crudgenerator.path')
        : __DIR__ . '/../stubs/';
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $this->crudName = $this->argument('name');
        $this->crudNameSingular = str_singular($this->crudName);


        $fields = $this->option('fields');
        $fieldsArray = explode(';', $fields);

        $this->formFields = array();

        if ($fields) {
            $x = 0;
            foreach ($fieldsArray as $item) {
                $itemArray = explode('#', $item);
                $this->formFields[$x]['data'] = trim($itemArray[0]);
                $this->formFields[$x]['title'] = isset($itemArray[3])?trim($itemArray[3]):trim($itemArray[0]);
                $x++;
            }
        }

        $scriptDirectory = config('script.path');
        if ($this->option('script-path')) {
            $userPath = $this->option('script-path');
            $path = $scriptDirectory . $userPath . '/' . $this->crudName . '/';
        } else {
            $path = $scriptDirectory . $this->crudName . '/';
        }
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $langFile = $this->viewDirectoryPath . 'script.stub';
        $newLangFile = $path . $this->crudName . '.js';
        if (!File::copy($langFile, $newLangFile)) {
            echo "failed to copy $langFile...\n";
        } else {
            $this->templateVars($newLangFile);
        }

        $this->info('Script [' . $path  . '] created successfully.');
    }

    /**
     * Translate form's fields.
     *
     * @param  string $newLangFile
     *
     * @return void
     */
    private function templateVars($newLangFile)
    {
        /*$messages = [];
        foreach($this->formFields as $field) {
            $index = $field['name'];
            $text = ucwords(strtolower(str_replace('_', ' ', $index)));
            $messages[] = "'$index' => '$text'";
        }
        */

        File::put($newLangFile, str_replace('%%headers%%', json_encode($this->formFields), File::get($newLangFile)));
        File::put($newLangFile, str_replace('%%crudName%%', $this->crudName, File::get($newLangFile)));
        File::put($newLangFile, str_replace('%%crudNameSingular%%', $this->crudNameSingular, File::get($newLangFile)));
    }
}
