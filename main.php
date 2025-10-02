<?php

declare(strict_types=1);

require_once 'class/dbconnect.php';
require_once 'class/contact_manager.php';
require_once 'class/command.php';

$contactManager = new ContactManager(DBConnect::getInstance()->getConnection());
$command = new Command($contactManager);
$command->run();

while (true) {
    switch (readline()) {
        case 'help':
            $command->help();
            break;
        case 'list':
            $command->list();
            break;
        case 'detail':
            $id = (int)readline("Entrez l'ID du contact : ");
            $command->detail($id);
            break;
        case 'create':
            $command->create();
            break;
        case 'modify':
            $id = (int)readline("Entrez l'ID du contact à modifier : ");
            $command->modify($id);
            break;
        case 'delete':
            $id = (int)readline("Entrez l'ID du contact à supprimer : ");
            $command->delete($id);
            break;
        case 'quit':
            exit("Au revoir !\n");
        default:
            echo "Commande inconnue\n";
    }
}
