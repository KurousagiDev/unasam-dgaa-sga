<?php
/**
 * Created by PhpStorm.
 * User: Jaime Correa
 * Date: 19/09/2016
 * Time: 15:16
 */

namespace app;


class RouteCollection extends \Illuminate\Routing\RouteCollection
{
    public function getNames()
    {
        return $this->nameList;
    }

    public function getNamesKeys()
    {
        return array_keys($this->nameList);
    }
}