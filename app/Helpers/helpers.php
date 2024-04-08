<?php 
use Aws\SecretsManager\SecretsManagerClient;
use Aws\Exception\AwsException;

    function getSecret()
    {
        $secretName = "ENV_Secret";
        $region = "us-east-1";

        $client = new SecretsManagerClient([
            'version' => 'latest',
            'region'  => $region
        ]);

        try {
            $result = $client->getSecretValue([
                'SecretId' => $secretName,
                'VersionStage' => 'AWSCURRENT',
            ]);

            if (isset($result['SecretString'])) {
                $secret = $result['SecretString'];
                return json_decode($secret, true);
            } else {
                return response()->json(['error' => 'Secret not found']);
            }
        } catch (AwsException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }