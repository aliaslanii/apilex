<?php

namespace AliAslani\Scramble\Infer;

use AliAslani\Scramble\Infer\Extensions\ExpressionExceptionExtension;
use AliAslani\Scramble\Infer\Extensions\ExpressionTypeInferExtension;
use AliAslani\Scramble\Infer\Extensions\InferExtension;
use AliAslani\Scramble\Infer\Handler\ArrayHandler;
use AliAslani\Scramble\Infer\Handler\ArrayItemHandler;
use AliAslani\Scramble\Infer\Handler\AssignHandler;
use AliAslani\Scramble\Infer\Handler\ClassHandler;
use AliAslani\Scramble\Infer\Handler\CreatesScope;
use AliAslani\Scramble\Infer\Handler\ExceptionInferringExtensions;
use AliAslani\Scramble\Infer\Handler\ExpressionTypeInferringExtensions;
use AliAslani\Scramble\Infer\Handler\FunctionLikeHandler;
use AliAslani\Scramble\Infer\Handler\PhpDocHandler;
use AliAslani\Scramble\Infer\Handler\PropertyHandler;
use AliAslani\Scramble\Infer\Handler\ReturnHandler;
use AliAslani\Scramble\Infer\Handler\ThrowHandler;
use AliAslani\Scramble\Infer\Handler\UnsetHandler;
use AliAslani\Scramble\Infer\Scope\Index;
use AliAslani\Scramble\Infer\Scope\NodeTypesResolver;
use AliAslani\Scramble\Infer\Scope\Scope;
use AliAslani\Scramble\Infer\Scope\ScopeContext;
use AliAslani\Scramble\Infer\Services\FileNameResolver;
use PhpParser\Node;
use PhpParser\NodeVisitorAbstract;
use WeakMap;

class TypeInferer extends NodeVisitorAbstract
{
    private array $handlers;

    public WeakMap $scopes;

    /**
     * @param  InferExtension[]  $extensions
     */
    public function __construct(
        private Index $index,
        public readonly FileNameResolver $nameResolver,
        private ?Scope $scope = null,
        array $extensions = [],
        array $handlers = [],
    ) {
        $this->handlers = [
            new FunctionLikeHandler,
            new AssignHandler,
            new UnsetHandler,
            new ClassHandler,
            new PropertyHandler,
            new ArrayHandler,
            new ArrayItemHandler,
            new ReturnHandler,
            new ThrowHandler,
            new ExpressionTypeInferringExtensions(array_values(array_filter(
                $extensions,
                fn ($ext) => $ext instanceof ExpressionTypeInferExtension,
            ))),
            new ExceptionInferringExtensions(array_values(array_filter(
                $extensions,
                fn ($ext) => $ext instanceof ExpressionExceptionExtension,
            ))),
            new PhpDocHandler,
            ...$handlers,
        ];

        $this->scopes = new WeakMap;
    }

    public function enterNode(Node $node)
    {
        $scope = $this->getOrCreateScope();

        foreach ($this->handlers as $handler) {
            if (! $handler->shouldHandle($node)) {
                continue;
            }

            if ($handler instanceof CreatesScope) {
                $this->scope = $handler->createScope($scope, $node);
                $this->scopes->offsetSet($node, $this->scope);
            }

            if (method_exists($handler, 'enter')) {
                $handler->enter($node, $this->scope);
            }
        }

        return null;
    }

    public function leaveNode(Node $node)
    {
        if ($node instanceof Node\Expr\CallLike && $this->scope) {
            $this->scope->calls[] = $node;
        }

        $shouldLeaveScope = false;

        foreach ($this->handlers as $handler) {
            if (! $handler->shouldHandle($node)) {
                continue;
            }

            if (method_exists($handler, 'leave')) {
                $handler->leave($node, $this->scope);
            }

            if ($handler instanceof CreatesScope) {
                $shouldLeaveScope = true;
            }
        }

        if ($shouldLeaveScope) {
            $this->scope = $this->scope->parentScope;
        }

        return null;
    }

    private function getOrCreateScope()
    {
        if (! isset($this->scope)) {
            $this->scope = new Scope(
                $this->index,
                new NodeTypesResolver,
                new ScopeContext,
                $this->nameResolver,
            );
        }

        return $this->scope;
    }

    public function getFunctionLikeScope(?Node $node): ?Scope
    {
        return $node ? $this->scopes->offsetGet($node) : null;
    }
}
