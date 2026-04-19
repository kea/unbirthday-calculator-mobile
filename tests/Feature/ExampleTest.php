<?php

test('returns a successful response', function () {
    $response = $this->withSession(['onboarding_seen' => true])->get('/');

    $response->assertOk();
});
