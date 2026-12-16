<?php


if (!function_exists('Box')) {

    /**
     * @param string type -> options => warranty - seo-local - auditoria-tecnica - contenidos-keywords - custom
     */
    function Box($type, $btnProps = "")
    {
        include __DIR__ . '/../../includes/data/box.php';

        include __DIR__ . '/../img/img.php';
        include __DIR__ . '/../button/button.php';
        include __DIR__ . '/../svg/svg-chevron.php';

        $data = $dataBox[$type];
        $otherImg = "";
        
        if (!function_exists('addImg')) {
            function addImg($arry)
            {
                $container = "";

                foreach ($arry as $key) {
                    $container .= Img($key["name"], 'class="' . $key["subname"] . '"');
                }

                return $container;
            }
            $otherImg = gettype($data["otherImg"]) == "array" ? addImg($data["otherImg"]) : Img($data["otherImg"]);
        }

        return '
        <article class="' . $type . ' box-tool">
            <div class="under">
                <div class="ellipse">
                    <div class="oneEllipse opacity"></div>
                    <div class="twoEllipse opacity"></div>
                </div>
                ' . $otherImg . '
            </div>
            <article class="content">
                <header class="header">
                    <h1 class="h1">' . $data["title"] . '</h1>
                    <p class="p">' . $data["content"] . '</p>
                </header>

                ' . Button(($data["href"]), $data["buttonText"] . Chevron(), ($btnProps == "" ? 'class="link button"' : $btnProps)) . '
                
            </article>
            <article class="image">
                ' . Img($data["image"]) . '
            </article>
        </article>
    ';


    }

}