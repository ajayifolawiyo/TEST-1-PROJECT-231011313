import { TeamMember, CaseStudy } from './types';

export const TEAM_MEMBERS: TeamMember[] = [
  {
    name: "Sir Alistair Montgomery, OBE",
    role: "Chairman & Senior Trade Advisor",
    bio: "Former Director of Trade Finance at Lloyds Banking Group with over 35 years of experience in structured credit, international trade guarantee underwriting, and sovereign trade brokerage.",
    linkedin: "linkedin.com/in/alistair-montgomery-example",
    avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=200&h=200",
    credentials: ["FIB (Fellow of Institute of Bankers)", "M.A. Oxford University", "Advises on ICC Banking Commission Drafts"]
  },
  {
    name: "Elena Rostova, CITF",
    role: "Managing Director, Credit & Risk",
    bio: "Expert in trade risk mitigation, SWIFT standards, and international compliance. Formerly credit risk officer at Deutsche Bank Frankfurt, specializing in URDG 758 structured bank guarantees.",
    linkedin: "linkedin.com/in/elena-rostova-example",
    avatar: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=200&h=200",
    credentials: ["Certified International Trade Finance (CITF)", "M.Sc. London School of Economics", "ICC UK Representative"]
  },
  {
    name: "Marcus Sterling, CDCS",
    role: "Head of SWIFT Operations",
    bio: "Oversees structuring and advising of MT760, MT700, and MT799 swift transmissions. Specializes in letter of credit structures under UCP 600 regulations for global commodity transactions.",
    linkedin: "linkedin.com/in/marcus-sterling-example",
    avatar: "https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&q=80&w=200&h=200",
    credentials: ["Certified Documentary Credit Specialist (CDCS)", "B.Sc. Imperial College London", "Ex-SWIFT UK Working Group"]
  },
  {
    name: "Fatima Al-Sayed, LL.M.",
    role: "General Counsel & Compliance Director",
    bio: "Dual-qualified corporate and trade lawyer specializing in cross-border credit defaults, arbitration, and KYC/AML compliance regimes for secondary financial instruments.",
    linkedin: "linkedin.com/in/fatima-alsayed-example",
    avatar: "https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=200&h=200",
    credentials: ["LL.M. in International Trade Law", "Member of the Bar of England & Wales", "ACAMS Certified AML Specialist"]
  }
];

export const CASE_STUDIES: CaseStudy[] = [
  {
    id: "CS-0921",
    title: "Maritime Trade & Steel Pipe Importation",
    industry: "Heavy Industry & Commodities",
    instrumentAmount: "USD 8,500,000",
    clientCountry: "United Kingdom",
    description: "An infrastructure engineering firm in London needed to guarantee performance payment to a major manufacturer in South Korea for high-grade pipeline steel without tying up their liquid operating capital.",
    outcome: "Global Bridge structured an SBLC governed by URDG 758. A top-tier European clearing bank issued the MT760 standby guarantee. The South Korean manufacturer accepted the terms, unlocking the production queue within 6 banking days. The client preserved their cash reserves for local assembly costs.",
    feedback: {
      author: "Robert Vance",
      position: "Chief Financial Officer, Vance Infrastructure Group",
      quote: "The professional structuring done by Global Bridge was outstanding. They worked directly with our corporate bank and the supplier's advising bank to ensure absolute SWIFT compliance under URDG 758. An invaluable partner for structured credit."
    }
  },
  {
    id: "CS-1104",
    title: "Global Agricultural Commodity Deal",
    industry: "Agriculture & Shipping",
    instrumentAmount: "EUR 4,200,000",
    clientCountry: "Netherlands",
    description: "An agro-trading house required a payment assurance guarantee for wheat supply consignments routed from Argentina through Rotterdam under UCP 600 guidelines.",
    outcome: "We structured a Standby Letter of Credit backed by blended collateral (partial cash + agricultural futures contract). The standby credit was accepted by the argentine agricultural export pool as secure performance guarantee, mitigating sovereign risk entirely.",
    feedback: {
      author: "Hannelore de Jong",
      position: "Director of Global Trade, AgriVantage B.V.",
      quote: "SBLC transactions can be a legal minefield. Elena and Marcus at Global Bridge drafted pristine MT760 parameters that prevented payment default risks while keeping our financing costs down to an efficient 1.15% fee."
    }
  },
  {
    id: "CS-1482",
    title: "Corporate Solar Farm Development Bond",
    industry: "Renewable Energy",
    instrumentAmount: "USD 12,000,000",
    clientCountry: "United States (California)",
    description: "A solar project developer needed to fulfill California municipal grid interconnection bond requirements before completing their long-term equity round.",
    outcome: "Global Bridge structured a financial standby guarantee governed by ISP98 (International Standby Practices). We collaborated with our primary lending syndicate to issue the MT760 guarantee within 10 days, allowing grid connection works to proceed on schedule.",
    feedback: {
      author: "David Vance Jr.",
      position: "VP of Finance, SolGenesis Renewables",
      quote: "We were stuck in regulatory limbo until Global Bridge structured our performance SBLC. Outstanding response times, absolute transparent advisory rates, and verifiable SWIFT tracking."
    }
  }
];

export const FAQS = [
  {
    q: "What is a Standby Letter of Credit (SBLC)?",
    a: "An SBLC (governed by ICC UCP 600 or ISP98) is a legal and financial commitment issued by a bank on behalf of a client (the Applicant) in favor of a third party (the Beneficiary). It acts as a safety net: the bank guarantees to pay the Beneficiary if the Applicant default on contract or payment obligations, subject to presentation of compliant documents."
  },
  {
    q: "How does Global Bridge SBLC Advisory facilitate this?",
    a: "Global Bridge is a bespoke trade finance advisory and underwriting consultancy. We are not a direct retail bank. Instead, we perform structure coordination, financial underwriting review, and collateral structuring. We draft compliant SWIFT MT760 documentation and route the final approved instrument for transmission through our primary SWIFT-member clearing bank syndicate (including top-tier European banks) ensuring global acceptability."
  },
  {
    q: "What are URDG 758, UCP 600, and ISP98?",
    a: "These are International Chamber of Commerce (ICC) regulatory frameworks:\n\n• URDG 758: Uniform Rules for Demand Guarantees (the global standard for performance BGs and SBLCs).\n• UCP 600: Uniform Customs and Practice for Documentary Credits (primarily governs standard commercial import/export letters of credit but frequently applied to SBLCs).\n• ISP98: International Standby Practices 1998 (specifically designed to govern financial and performance-based Standby Letters of Credit)."
  },
  {
    q: "What are the standard pricing models?",
    a: "We believe in absolute financial transparency. Standard pricing consists of:\n1. Structuring & Advisory Fee: 0.85% to 1.50% per annum of the instrument face value (minimum £15,000).\n2. SWIFT Transmission Tariff: A flat €850 transmission cost per MT760 message.\n3. Legal Review & AML Fee: Flat £2,500 for secondary document verification.\nAll advisory fees are fully listed in our pre-issuance binding contract, with zero hidden charges."
  },
  {
    q: "How are SBLCs verified by beneficiaries?",
    a: "SBLCs are high-value instruments. Genuine beneficiaries will verify an SBLC through bank-to-bank SWIFT protocols (specifically MT799 free-format inquiries or MT760 advice). We also support real-time digital registration on our secure Client Compliance ledger for advisory pre-approvals, allowing corporate parties to quickly check verification certificates."
  }
];

export const VERIFIED_LEDGER_ITEMS: Record<string, {
  ref: string;
  applicant: string;
  beneficiary: string;
  amount: string;
  status: 'ACTIVE' | 'SETTLED' | 'UNDER_REVIEW' | 'EXPIRED';
  issueDate: string;
  expiryDate: string;
  issuingBank: string;
  rules: string;
}> = {
  "GBA-SBLC-124982": {
    ref: "GBA-SBLC-124982",
    applicant: "Vance Infrastructure Group Ltd (UK)",
    beneficiary: "Hyundai Heavy Steel Corp (KR)",
    amount: "USD 8,500,000.00",
    status: "ACTIVE",
    issueDate: "2026-03-12",
    expiryDate: "2027-03-11",
    issuingBank: "Barclays Bank PLC (London)",
    rules: "ICC URDG 758"
  },
  "GBA-SBLC-982142": {
    ref: "GBA-SBLC-982142",
    applicant: "AgriVantage Trading B.V. (NL)",
    beneficiary: "Argentine Grain Export Pool (AR)",
    amount: "EUR 4,200,000.00",
    status: "SETTLED",
    issueDate: "2025-05-20",
    expiryDate: "2026-05-19",
    issuingBank: "Deutsche Bank AG (Frankfurt)",
    rules: "ICC UCP 600"
  },
  "GBA-SBLC-763291": {
    ref: "GBA-SBLC-763291",
    applicant: "SolGenesis Renewables LLC (US)",
    beneficiary: "California Power Grid Corp (US)",
    amount: "USD 12,000,000.00",
    status: "ACTIVE",
    issueDate: "2026-06-01",
    expiryDate: "2027-05-31",
    issuingBank: "HSBC Bank USA N.A. (New York)",
    rules: "ICC ISP98"
  },
  "GBA-SBLC-314892": {
    ref: "GBA-SBLC-314892",
    applicant: "Atlas Mining Resources (AU)",
    beneficiary: "Port of Rotterdam Logistics (NL)",
    amount: "USD 3,100,000.00",
    status: "UNDER_REVIEW",
    issueDate: "2026-07-15",
    expiryDate: "2027-07-14",
    issuingBank: "Lloyds Bank PLC (London)",
    rules: "ICC URDG 758"
  }
};
