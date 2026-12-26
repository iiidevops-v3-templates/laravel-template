<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AppTest extends TestCase
{
    public function test_health(): void
    {
        $this->get('/up')->assertOk();
    }

    #[TestWith(['/', 'World'])]
    #[TestWith(['/?name=', 'World'])]
    #[TestWith(['/?name[]=a', 'World'])]
    #[TestWith(['/?name=Amy', 'Amy'])]
    #[TestWith(['/?name=<b>', '&lt;b&gt;'])]
    public function test_page(string $url, string $name): void
    {
        $this->get($url)->assertOk()->assertSee("<h1>Hello, $name!</h1>", false);
    }

    #[TestWith(['/api/hello', 'World'])]
    #[TestWith(['/api/hello?name=Amy', 'Amy'])]
    public function test_hello(string $url, string $name): void
    {
        $this->get($url)->assertOk()->assertExactJson(['message' => "Hello, $name!"]);
    }

    #[TestWith(['/api/hello?name='])]
    #[TestWith(['/api/hello?name[]=a'])]
    public function test_hello_rejects_what_is_not_a_name(string $url): void
    {
        $this->get($url)->assertUnprocessable();
    }
}
