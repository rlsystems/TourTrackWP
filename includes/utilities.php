<?php


//Console Log Utility--------------
function console_log($data)
{
    echo '<script>';
    echo 'console.log(' . json_encode($data) . ')';
    echo '</script>';
}
//--------------------------------

//FORMATTING -----------------------
function removePtags($text)
{
    $formatted_text = str_replace(['<p>', '</p>'], '', $text);

    return $formatted_text;
}



function generateIndex($html)
{
    preg_match_all('/<h2([^>]*)>(.*?)<\/h2>/i', $html, $matches, PREG_SET_ORDER);

    $index = "<ul>";
    $count = 0;

    foreach ($matches as $match) {
        $attributes = $match[1];
        $text = strip_tags($match[2]);

        $slug = strtolower(str_replace("--", "-", preg_replace('/[^\da-z&]/i', '-', str_replace('&', 'and', $text))));

        $anchor = '<div name="' . $slug . '" class="toc-link">' . $text . '</div>';
        $replacement = "<h2{$attributes}>{$anchor}</h2>";

        $html = str_replace($match[0], $replacement, $html);

        $index .= '<li class="aside-title ' . $slug . ' ' . ($count == 0 ? "active" : "") . '">
            <a href="#' . $slug . '" class="toc-link">' . $text . '</a>
        </li>';

        $count++;
    }

    $index .= "</ul>";

    return ["html" => $html, "index" => $index];
}


// slugify text
function slugify($text, string $divider = '-')
{
  // replace non letter or digits by divider
  $text = preg_replace('~[^\pL\d]+~u', $divider, $text);

  // transliterate
  $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

  // remove unwanted characters
  $text = preg_replace('~[^-\w]+~', '', $text);

  // trim
  $text = trim($text, $divider);

  // remove duplicate divider
  $text = preg_replace('~-+~', $divider, $text);

  // lowercase
  $text = strtolower($text);

  if (empty($text)) {
    return 'n-a';
  }

  return $text;
}

?>


