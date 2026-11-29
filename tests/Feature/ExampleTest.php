<?php

it('redirige vers la connexion quand le tableau de bord est protege', function () {
    $this->get('/')->assertRedirect(route('login'));
});
