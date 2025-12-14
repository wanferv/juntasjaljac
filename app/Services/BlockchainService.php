<?php

namespace App\Services;

use App\Models\BlockchainBlock;
use Carbon\Carbon;

class BlockchainService
{
    public function createBlock($data)
    {
        $lastBlock = BlockchainBlock::orderBy('index', 'desc')->first();
        
        $index = $lastBlock ? $lastBlock->index + 1 : 0;
        $previousHash = $lastBlock ? $lastBlock->hash : '0';
        $timestamp = Carbon::now();
        $nonce = 0;
        
        $hash = $this->calculateHash($index, $previousHash, $timestamp, $data, $nonce);

        // Simple Proof of Work (optional, keeping it simple for now)
        // while (substr($hash, 0, 2) !== '00') {
        //     $nonce++;
        //     $hash = $this->calculateHash($index, $previousHash, $timestamp, $data, $nonce);
        // }

        return BlockchainBlock::create([
            'index' => $index,
            'timestamp' => $timestamp,
            'data' => $data,
            'previous_hash' => $previousHash,
            'hash' => $hash,
            'nonce' => $nonce,
        ]);
    }

    public function calculateHash($index, $previousHash, $timestamp, $data, $nonce)
    {
        return hash('sha256', $index . $previousHash . $timestamp . json_encode($data) . $nonce);
    }

    /**
     * Genera un hash único para un voto.
     * 
     * @param array $data Datos del voto
     * @return string Hash SHA-256
     */
    public function hashVoto($data)
    {
        // Incluimos un salt o timestamp para asegurar unicidad si es necesario,
        // pero para integridad de voto, hash de los datos es suficiente.
        return hash('sha256', json_encode($data));
    }

    public function verifyChain()
    {
        $blocks = BlockchainBlock::orderBy('index', 'asc')->get();

        for ($i = 1; $i < $blocks->count(); $i++) {
            $currentBlock = $blocks[$i];
            $previousBlock = $blocks[$i - 1];

            if ($currentBlock->previous_hash !== $previousBlock->hash) {
                return false;
            }

            $recalculatedHash = $this->calculateHash(
                $currentBlock->index,
                $currentBlock->previous_hash,
                $currentBlock->timestamp,
                $currentBlock->data,
                $currentBlock->nonce
            );

            if ($currentBlock->hash !== $recalculatedHash) {
                return false;
            }
        }

        return true;
    }
}
