export interface SBLCCalculationRequest {
  faceValue: number;
  tenorMonths: number;
  collateralPercentage: number;
  riskCategory: 'Low' | 'Medium' | 'High';
}

export interface SBLCCalculationResult {
  structuringFee: number;
  transmissionTariff: number;
  legalReviewFee: number;
  totalFee: number;
  requiredCollateral: number;
  aprPercentage: number;
}

export interface ChatMessage {
  role: 'user' | 'model';
  text: string;
  timestamp: string;
}

export interface SBLCDraftRequest {
  applicant: string;
  beneficiary: string;
  amount: number;
  currency: string;
  expiryDate: string;
  issuingBank: string;
  purpose: string;
  rules: 'URDG758' | 'UCP600' | 'ISP98';
}

export interface TeamMember {
  name: string;
  role: string;
  bio: string;
  linkedin: string;
  avatar: string;
  credentials: string[];
}

export interface CaseStudy {
  id: string;
  title: string;
  industry: string;
  instrumentAmount: string;
  clientCountry: string;
  description: string;
  outcome: string;
  feedback: {
    author: string;
    position: string;
    quote: string;
  };
}
