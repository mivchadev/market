<?php

function Figures() {
    
    function Items(){
        $figures = [
            [
               "name" => "Países Cubiertos",
               "number" => 90,
               "symbol" => "+"
            ],
            [
               "name" => "Tasa de Éxito",
               "number" => 99,
               "symbol" => "%"
            ],
            [
               "name" => "Proyectos Completados",
               "number" => 150,
               "symbol" => "+"
            ],
            [
               "name" => "Clientes",
               "number" => 200,
               "symbol" => "+"
            ]
        ];

         $container = "";

        foreach($figures as $key) {
            $value = $key["symbol"] == "+" ? $key["symbol"].$key["number"] : $key["number"].$key["symbol"];
            $container .= ' 
                <article class="item anim-figures">
                    <span class="one" data-value="'.$value.'" data-symbol="'.$key['symbol'].'">'.$value.'</span>
                    <span class="two">'.$key['name'].'</span>
                </article>
            ';
        }

        return $container;
   }

    return '
        <section class="figures">
            '.Items().'
        </section>
    ';
}