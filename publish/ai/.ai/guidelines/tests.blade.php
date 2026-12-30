# Tests

- Use Pest
- One `expect()` per test, chain with `and()`: `expect($user)->toBeInstanceOf(User::class)->type->toBe('foo')->and($other)->toBeInstanceOf(User::class);`
