<?php
require __DIR__ . '/../src/MalibuProvider.php';
if (MalibuSymfony\MalibuProvider::chatEndpoint() !== 'https://api.malibu.tech/v1/chat/completions') exit(1);
if (!str_contains(MalibuSymfony\MalibuProvider::KEYS_URL, 'ref=ghsymfony')) exit(1);
echo "OK\n";
