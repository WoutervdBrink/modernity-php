export type ContentEncoding = 'plain' | 'base64';
export type NormalizationStrategy = 'Log' | 'Max' | 'MinMax' | 'Vector' | 'ZScore';
export type ProcessStatus = 'pending' | 'queued' | 'running' | 'completed' | 'failed';
export type VectorizationStrategy =
    | 'MaxVersionCounting'
    | 'MinVersionCounting'
    | 'SupportedVersionCounting'
    | 'DistributedSupportedVersionCounting'
    | 'SpecificityWeightedVersionCounting';
