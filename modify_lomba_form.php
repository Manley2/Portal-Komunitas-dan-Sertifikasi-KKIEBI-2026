<?php

$filePath = "resources/views/modules/lomba/pendaftaran-lomba.blade.php";
$content = file_get_contents($filePath);

$fields = [
    'nama', 'nim', 'email', 'program_studi', 'whatsapp', 
    'pilihan_peran', 'motivasi', 'status_tim', 'pernyataan_komitmen'
];

$fieldsetFields = ['program_studi', 'pilihan_peran', 'status_tim', 'pernyataan_komitmen'];

foreach ($fields as $field) {
    if (in_array($field, $fieldsetFields)) {
        // Find fieldset block
        $pattern = '/(<fieldset class="field-group">\s*<legend>)(.*?)(<\/legend>.*?name="' . $field . '".*?<\/fieldset>)/s';
        
        $content = preg_replace_callback($pattern, function($matches) use ($field) {
            $innerContent = $matches[3];
            $hasRequiredAttr = strpos($innerContent, 'required') !== false;
            
            if ($hasRequiredAttr) {
                // Remove word required that sits loosely inside the input tag
                // Specifically looking for required before >
                $innerContent = preg_replace('/\s+required\s*>/', " {{ (\$config['fields']['$field']['required'] ?? true) ? 'required' : '' }}>", $innerContent, 1);
            } else {
                // Just in case it doesn't have required but a fieldset should have it.
            }
            
            $replacement = "@if(\$config['fields']['$field']['visible'] ?? true)\n" .
                           $matches[1] . "{{ \$config['fields']['$field']['label'] ?? '$matches[2]' }}" . $innerContent .
                           "\n@endif";
            return $replacement;
        }, $content);
    } else {
        // Normal fields (nama, nim, email, whatsapp, motivasi)
        $pattern = '/(<div class="field-group">\s*<label for="' . $field . '">)(.*?)(<\/label>\s*<([a-z]+)[^>]*?name="' . $field . '"[^>]*?>)(.*?<\/(div)>)/s';
        $content = preg_replace_callback($pattern, function($matches) use ($field) {
            $oldLabel = $matches[2];
            $bodyBeforeRequired = $matches[3]; // Everything from </label> up to the closing `>` of the input/textarea.
            $bodyAfterRequired = $matches[5]; // Everything after the `>` (like textarea innerText, and </div>)

            $newLabel = "{{ \$config['fields']['$field']['label'] ?? '$oldLabel' }}";
            $requiredStr = "{{ (\$config['fields']['$field']['required'] ?? true) ? 'required' : '' }}";

            // Process placeholder if it exists in the input tag
            $bodyBeforeRequired = preg_replace_callback('/placeholder="([^"]*)"/', function($ph_matches) use ($field) {
                return "placeholder=\"{{ \$config['fields']['$field']['placeholder'] ?? '" . $ph_matches[1] . "' }}\"";
            }, $bodyBeforeRequired);

            // Handle required attribute in the input tag
            if (strpos($bodyBeforeRequired, 'required') !== false) {
                 $bodyBeforeRequired = preg_replace('/\s+required/', ' ' . $requiredStr, $bodyBeforeRequired);
            } else {
                 // Inject required right before the end of the opening tag
                 $bodyBeforeRequired = preg_replace('/>$/', ' ' . $requiredStr . '>', $bodyBeforeRequired);
            }

            $replacement = "@if(\$config['fields']['$field']['visible'] ?? true)\n" .
                           $matches[1] . $newLabel . $bodyBeforeRequired . $bodyAfterRequired . "\n@endif";
            
            return $replacement;
        }, $content);
    }
}
file_put_contents($filePath, $content);
echo "Modification complete.";
