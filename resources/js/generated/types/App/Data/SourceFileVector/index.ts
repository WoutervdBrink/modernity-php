import { VectorizationStrategy } from '../../Models/Enums';
import { ModernityVector } from '../Analysis';
import { NormalizedVectorData } from '../NormalizedVector';
export type SourceFileVectorData = {
    id: number;
    sha256: string;
    vectorization_strategy: VectorizationStrategy;
    modernity_vector: ModernityVector;
    created_at: string | null;
    updated_at: string | null;
    normalized_vectors?: NormalizedVectorData[];
};
