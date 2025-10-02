<?php

declare(strict_types=1);

require_once 'contact_manager.php';
require_once 'contact.php';
require_once 'dbconnect.php';

class Command
{
    private ContactManager $contactManager;

    public function __construct(ContactManager $contactManager)
    {
        $this->contactManager = $contactManager;
    }

    public function run(): void
    {
        echo "Entrez votre commande (help, list, detail, create, modify, delete, quit) :\n";
    }

    public function help(): void
    {
        echo "help : affiche cette aide,\n";
        echo "list : liste les contacts,\n";
        echo "detail : affiche un contact,\n";
        echo "create : crée un contact,\n";
        echo "modify : modifie un contact,\n";
        echo "delete : supprime un contact,\n";
        echo "quit : quitte le programme\n";
    }

    public function list(): void
    {
        $contacts = $this->contactManager->findAll();
        foreach ($contacts as $contact) {
            echo $contact->toString() . PHP_EOL;
        }
    }

    public function detail(int $id): void
    {
        $contact = $this->contactManager->findById($id);
        if ($contact) {
            echo $contact->toString() . PHP_EOL;
        } else {
            echo "Contact avec l'ID $id non trouvé." . PHP_EOL;
        }
    }

    public function create(): void
    {
        $name = readline("Entrez le nom : ");
        $email = readline("Entrez l'email : ");
        $phone_number = readline("Entrez le numéro de téléphone : ");
        $contact = new Contact(0, $name, $email, $phone_number);
        $this->contactManager->create($contact);
        echo "Contact créé : $name, $email, $phone_number" . PHP_EOL;
    }

    public function modify(int $id): void
    {
        $contact = $this->contactManager->findById($id);

        if ($contact) {
            $name = readline("Entrez le nouveau nom (actuel: {$contact->getName()}): ");
            $email = readline("Entrez le nouvel email (actuel: {$contact->getEmail()}): ");
            $phone_number = readline("Entrez le nouveau numéro de téléphone (actuel: {$contact->getPhoneNumber()}): ");
            if ($name) {
                $contact->setName($name);
            }
            if ($email) {
                $contact->setEmail($email);
            }
            if ($phone_number) {
                $contact->setPhoneNumber($phone_number);
            }

            $this->contactManager->modify($contact);

            echo "Contact mis à jour : " . $contact->toString() . PHP_EOL;
        } else {
            echo "Contact avec l'ID $id non trouvé." . PHP_EOL;
        }
    }

    public function delete(int $id): void
    {
        $this->contactManager->delete($id);
        echo "Contact avec l'ID $id supprimé." . PHP_EOL;
    }
}
