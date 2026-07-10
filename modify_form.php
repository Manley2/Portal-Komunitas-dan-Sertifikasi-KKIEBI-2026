<?php

$filePath = "resources/views/modules/sertifikasi/pendaftaran-sertifikasi.blade.php";
$content = file_get_contents($filePath);

$fields = [
    'nama', 'nip', 'status_pegawai', 'program_studi', 'kategori', 
    'judul_sertifikasi', 'tanggal_pelaksanaan', 'waktu_pelaksanaan', 
    'tempat', 'penyelenggara', 'cp_penyelenggara', 'web_penyelenggara', 
    'biaya', 'justifikasi_pemilihan_judul', 'email', 'whatsapp', 'poster_sertifikasi'
];

foreach ($fields as $field) {
    if ($field == 'program_studi') {
        $pattern = '/(<fieldset class="field-group">\s*<legend>)(.*?)(<\/legend>.*?name="' . $field . '".*?@if \(\$loop->first\)) required (@endif.*?(<\/fieldset>|<\/div>\s*<\/fieldset>))/s';
        $content = preg_replace_callback($pattern, function($matches) use ($field) {
            $replacement = "@if(\$config['fields']['$field']['visible'] ?? true)\n" .
                           $matches[1] . "{{ \$config['fields']['$field']['label'] ?? '$matches[2]' }}" . $matches[3] .
                           "{{ (\$config['fields']['$field']['required'] ?? true) ? 'required' : '' }} " . 
                           $matches[4] . "\n@endif";
            return $replacement;
        }, $content);
    } else {
        $pattern = '/(<div class="field-group">\s*<label for="' . $field . '">)(.*?)(<\/label>\s*<(input|textarea)[\s\S]*?id="' . $field . '"[\s\S]*?name="' . $field . '"[\s\S]*?)required([\s\S]*?<\/(div)>)/s';
        $content = preg_replace_callback($pattern, function($matches) use ($field) {
            $oldLabel = $matches[2];
            $bodyBeforeRequired = $matches[3];
            $bodyAfterRequired = $matches[5];

            // In backend we handle label, here we inject required
            $newLabel = "{{ \$config['fields']['$field']['label'] ?? '$oldLabel' }}";
            $requiredStr = "{{ (\$config['fields']['$field']['required'] ?? true) ? 'required' : '' }}";

            // Now let's try to replace the value of the placeholder attribute if it exists
            $bodyBeforeRequired = preg_replace_callback('/placeholder="([^"]*)"/', function($ph_matches) use ($field) {
                return "placeholder=\"{{ \$config['fields']['$field']['placeholder'] ?? '" . $ph_matches[1] . "' }}\"";
            }, $bodyBeforeRequired);

            $replacement = "@if(\$config['fields']['$field']['visible'] ?? true)\n" .
                           $matches[1] . $newLabel . $bodyBeforeRequired .
                           $requiredStr . $bodyAfterRequired . "\n@endif";
            
            return $replacement;
        }, $content);
    }
}

// Special check for poster_sertifikasi because it might not be matched by the pattern above if missing some tags or formatting. 
// BUT wait, in the pattern above I didn't require placeholder. It says `[\s\S]*?required`. So it should match poster_sertifikasi. Let's see if it did previously.

file_put_contents($filePath, $content);
echo "Modification complete.";
