import { NormalizationStrategy } from '../../Models/Enums';
import { ModernityVector } from '../Analysis';
export type NormalizedVectorData = {
    id: number;
    normalization_strategy: NormalizationStrategy;
    modernity_vector: ModernityVector;
    created_at: string | null;
    updated_at: string | null;
};
