import { NormalizationStrategy, VectorizationStrategy } from '../../../Models/Enums';
export type NormalizeSourceFileVectorRequestData = {
    normalizationStrategy?: NormalizationStrategy | null;
};
export type VectorizeSourceFileRequestData = {
    vectorizationStrategy?: VectorizationStrategy | null;
};
