<?php

namespace Stable\Core;

use Closure;
use Exception;
use Stable\Core\Container\BindingBuilder;

/**
 * The Container is responsible for managing and resolving dependencies across the framework, enabling Inversion of
 * Control (IoC) and reducing coupling between components. It acts as the central point for object instantiation and
 * dependency injection.
 *
 * @author Caio Albuquerque (mex890) <abcv.tenorio@gmail.com>
 */
interface Container
{
    /**
     * Register a binding in the container.
     * The given abstract type will be resolved to the provided concrete implementation.
     * The concrete may be a class name or a Closure acting as a factory.
     *
     * @param string $contract The abstraction (interface or class) being registered.
     * @param string|Closure|null $concrete The concrete implementation or factory.
     * @return static
     */
    public function bind(string $contract, string|Closure|null $concrete = null): static;

    /**
     * Register an existing instance as a singleton in the container.
     * The given instance will always be returned when resolving the abstraction.
     *
     * @param string $contract The abstraction or class name.
     * @param object $instance The instance to register.
     * @return static
     */
    public function instance(string $contract, object $instance): static;

    /**
     * Register a singleton binding in the container.
     * The resolved instance will be shared and reused for every subsequent resolution.
     * The concrete may be a class name or a Closure acting as a factory.
     *
     * @param string $contract The abstraction (interface or class) being registered.
     * @param string|Closure $concrete The concrete implementation or factory.
     * @return static
     */
    public function singleton(string $contract, string|Closure $concrete): static;

    /**
     * Resolve and return an instance of the given abstraction.
     * If the abstraction is bound, the container will resolve its concrete implementation.
     * Otherwise, it will attempt to auto-resolve the class using reflection.
     *
     * @param string $contract The abstraction or class name to resolve.
     * @return mixed The resolved instance.
     * @throws Exception If the dependency cannot be resolved.
     */
    public function get(string $contract): mixed;

    /**
     * Determine if the given abstraction is bound in the container.
     *
     * @param string $contract The abstraction or class name.
     * @return bool True if the binding exists, false otherwise.
     */
    public function has(string $contract): bool;

    /**
     * Define an alias for a given abstraction.
     * Allows resolving the same binding using a different name.
     *
     * @param string $contract The original abstraction.
     * @param string $alias The alias name.
     * @return static
     */
    public function alias(string $contract, string $alias): static;

    /**
     * Determine if the given abstraction has already been resolved.
     *
     * @param string $contract The abstraction or class name.
     * @return bool True if the abstraction has been resolved.
     */
    public function resolved(string $contract): bool;

    /**
     * Remove a binding or instance from the container.
     * This will clear both the binding definition and any resolved instance.
     *
     * @param string $contract The abstraction or class name.
     * @return bool
     */
    public function forget(string $contract): bool;

    /**
     * Begin a contextual binding definition.
     * Allows specifying different implementations of an abstraction
     * depending on the consuming class.
     *
     * @param string $concrete The target class requiring the dependency.
     * @return BindingBuilder
     */
    public function when(string $concrete): BindingBuilder;

    /**
     * Extend an existing binding with additional behavior.
     * This allows decorating or modifying a resolved instance.
     *
     * @param string $contract The abstraction being extended.
     * @param Closure $closure The extension logic.
     * @return void
     */
    public function extend(string $contract, Closure $closure): void;

    /**
     * Assign one or more abstractions to a given tag.
     * Tags allow grouping and resolving multiple services at once.
     *
     * @param string[] $contracts List of abstractions.
     * @param string $tag The tag name.
     * @return static
     */
    public function tag(array $contracts, string $tag): static;

    /**
     * Resolve all abstractions assigned to a given tag.
     *
     * @param string $tag The tag name.
     * @return array List of resolved instances.
     */
    public function tagged(string $tag): array;

    /**
     * Call the given callable and automatically inject its dependencies.
     * The container will resolve method parameters using dependency injection.
     *
     * @param callable $callback The callable to invoke.
     * @param array $parameters Optional manually provided parameters.
     * @return mixed The result of the callable execution.
     */
    public function call(callable $callback, array $parameters = []): mixed;

    /**
     * Get a factory closure for the given abstraction.
     * Each invocation of the returned closure will resolve a new instance.
     *
     * @param string $contract The abstraction or class name.
     * @return Closure A factory function.
     */
    public function factory(string $contract): Closure;

    /**
     * Register a scoped binding in the container.
     * Scoped bindings are resolved once per lifecycle (e.g., per request).
     * The concrete may be a class name or a Closure acting as a factory.
     *
     * @param string $contract The abstraction or class name.
     * @param string|Closure $concrete The concrete implementation or factory.
     * @return void
     */
    public function scoped(string $contract, string|Closure $concrete): void;

    /**
     * Resolve the given abstraction into a concrete instance.
     *
     * @param string $contract
     * @return mixed
     */
    public function resolve(string $contract): mixed;

    /**
     * Instantiate the given concrete implementation.
     * Uses reflection to resolve and inject dependencies.
     *
     * @param string|Closure $concrete
     * @return mixed
     */
    public function build(string|Closure $concrete): mixed;

    /**
     * Resolve an array of constructor dependencies.
     *
     * @param array $parameters
     * @return array
     */
    public function resolveDependencies(array $parameters): array;
}