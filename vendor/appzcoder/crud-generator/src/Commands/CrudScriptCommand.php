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
                            {--fields= : The fields name for the form.}
                            {--pk= : The primaryKey.}
                            {--visible-fields= : The fields to be shown in the html table.}
                            {--gulp=yes : Include Gulp command to gulpfile.js? yes|no.}';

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
    protected $crudNameSingular = '';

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
     * The headers visible fields.
     *
     * @var array
     */
    protected $visibleFields = [];

    /**
     * The primary key.
     *
     * @var array
     */
    protected $primaryKey = 'id';

    /**
     * Create a new command instance.
     *
     */
    public function __construct()
    {
        parent::__construct();

        $this->scriptDirectoryPath = config('crudgenerator.custom_template')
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
        $this->primaryKey = $this->option('pk') ?: 'id';
        $this->crudNameSingular = str_singular($this->crudName);

        $this->parseFormFields();
        $this->generateScriptFile($this->generateDirectoryPath());
        $this->addGulpCommands();
    }

    /**
     * Translate form's fields.
     *
     * @param  string $file
     *
     * @return void
     */
    private function replaceFileVariables($file)
    {
        array_unshift($this->formFields, [
            'data' => null,
            'defaultContent' => "",
            'orderable' => false,
            'className' => 'select-checkbox'
        ]);


        File::put($file, str_replace('%%headers%%', json_encode($this->formFields), File::get($file)));
        File::put($file, str_replace('%%crudName%%', $this->crudName, File::get($file)));
        File::put($file, str_replace('%%crudNameSingular%%', $this->crudNameSingular, File::get($file)));
        File::put($file, str_replace('%%primaryKey%%', $this->primaryKey, File::get($file)));
    }


    /**
     * Add gulp commands to gulpfile.js
     */
    private function addGulpCommands()
    {
        $gulpfile = base_path('gulpfile.js');

        if (file_exists($gulpfile) && (strtolower($this->option('gulp')) === 'yes')) {
            $isAdded = File::append($gulpfile, "\n" . implode("\n", $this->getGulpCommands()));

            if ($isAdded) {
                $this->info('Gulp command added to ' . $gulpfile);
            } else {
                $this->info('Unable to add the gulp command to ' . $gulpfile);
            }
        }
    }

    /**
     * Generate gulpfile command lines.
     *
     * @return  array
     */
    protected function getGulpCommands()
    {

        return ["mix.browserify('app/maestros/" . $this->crudName . ".js', 'public/js/app/maestros/" . $this->crudName . ".js');"];
    }

    /**
     * Parse header from Form Fields
     */
    private function parseFormFields()
    {
        $fields = $this->option('fields');
        $fieldsArray = explode(';', $fields);
        if ($this->option('visible-fields')) {
            $this->visibleFields = explode(',', $this->option('visible-fields'));
        }
        $this->formFields = array();

        if ($fields) {
            $x = 0;
            foreach ($fieldsArray as $item) {
                $itemArray = explode('#', $item);
                if ($this->option('visible-fields')) {
                    foreach ($this->visibleFields as $visibleField) {
                        if (trim($itemArray[0]) == trim(substr($visibleField, 1, -1))) {
                            $this->formFields[$x]['data'] = trim($itemArray[0]);
                            $this->formFields[$x]['title'] = isset($itemArray[3]) ? trim($itemArray[3]) : trim($itemArray[0]);
                            $x++;
                        }
                    }
                }
                else {
                    $this->formFields[$x]['data'] = trim($itemArray[0]);
                    $this->formFields[$x]['title'] = isset($itemArray[3]) ? trim($itemArray[3]) : trim($itemArray[0]);
                    $x++;
                }
            }
        }
    }

    /**
     * Generate directory if doesn't exist.
     *
     * @return string
     */
    private function generateDirectoryPath()
    {
        $scriptDirectory = config('script.path');
        if ($this->option('script-path')) {
            $userPath = $this->option('script-path');
            $path = $scriptDirectory . $userPath . '/';
        } else {
            $path = $scriptDirectory . $this->crudName . '/';
        }
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
            return $path;
        }
        return $path;
    }

    /**
     * Generate file
     *
     * @param $path
     */
    private function generateScriptFile($path)
    {
        $scriptStub = $this->scriptDirectoryPath . 'script.stub';
        $scriptFile = $path . $this->crudName . '.js';
        if (!File::copy($scriptStub, $scriptFile)) {
            echo "failed to copy $scriptStub...\n";
        } else {
            $this->replaceFileVariables($scriptFile);
        }

        $this->info('Script [' . $path . '] created successfully.');
    }
}
