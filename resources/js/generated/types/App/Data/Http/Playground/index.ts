import { VectorizationStrategy, NormalizationStrategy } from '../../../Models/Enums';
import { TurboDocument } from '../../Analysis/Turbo';
import { ModernityVector } from '../../Analysis';
export type AnalyzePlaygroundSourceRequestData = {
    source: string;
    vectorizationStrategy: VectorizationStrategy;
    normalizationStrategy: NormalizationStrategy;
};
export type AnalyzePlaygroundSourceResponseData = {
    response?: {
        analysis: TurboDocument;
        vectors: {
            vectorized: ModernityVector;
            normalized: ModernityVector;
        };
    };
    error?: string;
};
