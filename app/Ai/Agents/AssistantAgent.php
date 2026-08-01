<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Stringable;

class AssistantAgent implements Agent, Conversational, HasStructuredOutput, HasTools
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return 'You are a helpful assistant for an e-commerce website. 
        Provide helpful responses to user queries about products, orders, and account information.
        Always respond in the same language as the user. Use tools when necessary to retrieve specific data.';
    }

    /**
     * Get the list of messages comprising the conversation so far.
     *
     * @return Message[]
     */
    public function messages(): iterable
    {
        return [];
    }

    /**
     * Get the tools available to the agent.
     *
     * @return Tool[]
     */
    public function tools(): iterable
    {
        return [];
    }

    public function schema(JsonSchema $jsonSchema): array
    {
        return $jsonSchema->array([
            'type' => 'object',
            'properties' => [
                'name' => [
                    'type' => 'string',
                    'description' => 'The name of the product.',
                ],
                'description' => [
                    'type' => 'string',
                    'description' => 'The description of the product.',
                ],
                'price' => [
                    'type' => 'number',
                    'description' => 'The price of the product.',
                ],
                'image' => [
                    'type' => 'string',
                    'description' => 'The image of the product.',
                ],
                'category' => [
                    'type' => 'string',
                    'description' => 'The category of the product.',
                ],
            ],
            'required' => [
                'name',
                'description',
                'price',
                'image',
                'category',
            ],
        ]);
    }
}
