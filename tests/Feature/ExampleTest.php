<?php

it('redirects the root to the default public language', function () {
    $response = $this->get('/');

    $response->assertRedirect('/fa');
});
