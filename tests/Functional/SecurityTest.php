<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SecurityTest extends WebTestCase
{
    public function testInviteEstRedirigeVersLogin(): void
    {
        $client = static::createClient();

        $client->request('GET', '/taches');

        $this->assertResponseRedirects('/login');
    }
   public function testInscriptionEtConnexion(): void
{
    $client = static::createClient();

    $crawler = $client->request('GET', '/register');
    $this->assertResponseIsSuccessful();

    $email = 'testuser+'.uniqid('', true).'@test.local';

    $form = $crawler->selectButton('Register')->form([
        'registration_form[email]' => $email,
        'registration_form[plainPassword]' => 'pass1234',
        'registration_form[agreeTerms]' => 1,
    ]);

    $client->submit($form);

    // si ton app fait login auto après register
    $this->assertResponseRedirects();
    $client->followRedirect();

    $client->request('GET', '/taches');
    $this->assertResponseIsSuccessful();
}
}
