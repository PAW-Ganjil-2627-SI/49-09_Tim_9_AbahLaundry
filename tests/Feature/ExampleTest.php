<?php

test('halaman awal mengarah ke order', function () {
    $this->get('/')->assertRedirect('/order');
});