<?php

declare(strict_types=1);

return [
    'learning_rate' => 'Tasso di apprendimento',
    'learning_rate_helper' => 'Es. 0.001',
    'batch_size' => 'Dimensione del batch',
    'batch_size_helper' => 'Es. 32',
    'epochs' => 'Epoche',
    'epochs_helper' => 'Es. 10',
    'dataset' => 'Dataset',
    'dataset1' => 'Dataset 1',
    'dataset2' => 'Dataset 2',
    'success_title' => 'Successo!',
    'success_body' => 'Il processo di fine-tuning è stato avviato con successo.',
    'error_title' => 'Errore!',
    'error_body' => 'Si è verificato un errore durante l\'avvio del fine-tuning.',
    'action_label' => 'Avvia Fine-Tuning',
    'navigation' => [
        'group' => 'Assistente AI',
        'icon' => 'heroicon-o-cog',
    ],
    'actions' => [
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
    ],
    'fields' => [
        'learningRate' => [
            'label' => 'learningRate',
        ],
        'batchSize' => [
            'label' => 'batchSize',
        ],
        'epochs' => [
            'label' => 'epochs',
        ],
        'dataset' => [
            'label' => 'dataset',
        ],
        'datasetFile' => [
            'label' => 'datasetFile',
        ],
    ],
    'learning_rate_hint' => 'Imposta il tasso di apprendimento per il fine-tuning',
    'batch_size_hint' => 'Numero di campioni per batch',
    'epochs_hint' => 'Numero di epoche di addestramento',
    'dataset_file' => 'File del dataset',
    'dataset_file_hint' => 'Carica il file del dataset per l\'addestramento',
];
