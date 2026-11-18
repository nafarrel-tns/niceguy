<?php

namespace Tests\Feature;

class ExampleTest extends FundFlowTestCase
{
    public function test_homepage_loads_without_data(): void
    {
        $this->get('/')->assertOk();
    }
}
